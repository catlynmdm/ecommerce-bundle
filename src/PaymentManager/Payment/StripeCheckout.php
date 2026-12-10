<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\PaymentManager\Payment;

use Catlyn\EcommerceBundle\Model\AbstractOrder;
use Catlyn\EcommerceBundle\OrderManager\OrderAgentInterface;
use Catlyn\EcommerceBundle\PaymentManager\Status;
use Catlyn\EcommerceBundle\PaymentManager\StatusInterface;
use Catlyn\EcommerceBundle\PaymentManager\V7\Payment\StartPaymentRequest\AbstractRequest;
use Catlyn\EcommerceBundle\PaymentManager\V7\Payment\StartPaymentResponse\StartPaymentResponseInterface;
use Catlyn\EcommerceBundle\PaymentManager\V7\Payment\StartPaymentResponse\UrlResponse;
use Catlyn\EcommerceBundle\PriceSystem\PriceInterface;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Stripe Checkout: the customer pays on a page hosted by Stripe and comes back to the
 * "return_url" of the start payment request. The result is read back from Stripe's API,
 * never taken from the query string.
 */
class StripeCheckout extends AbstractPayment
{
    public const CANCEL_PARAM = 'stripe_cancelled';

    /** currencies Stripe counts in whole units */
    private const ZERO_DECIMAL = ['BIF', 'CLP', 'DJF', 'GNF', 'JPY', 'KMF', 'KRW', 'MGA', 'PYG', 'RWF', 'UGX', 'VND', 'VUV', 'XAF', 'XOF', 'XPF'];

    private string $secretKey;

    private string $apiBase;

    /** @var list<string> */
    private array $paymentMethodTypes;

    private ?string $submitMessage;

    private array $authorizedData = [];

    private HttpClientInterface $httpClient;

    public function __construct(array $options = [], ?HttpClientInterface $httpClient = null)
    {
        $this->processOptions($this->configureOptions(new OptionsResolver())->resolve($options));
        $this->httpClient = $httpClient ?? HttpClient::create();
    }

    protected function processOptions(array $options): void
    {
        parent::processOptions($options);
        $this->secretKey = $options['secret_key'];
        $this->apiBase = rtrim($options['api_base'], '/');
        $this->paymentMethodTypes = $options['payment_method_types'];
        $this->submitMessage = $options['submit_message'];
    }

    protected function configureOptions(OptionsResolver $resolver): OptionsResolver
    {
        parent::configureOptions($resolver);
        $resolver
            ->setRequired('secret_key')
            ->setAllowedTypes('secret_key', 'string')
            ->setDefault('api_base', 'https://api.stripe.com')
            ->setAllowedTypes('api_base', 'string')
            ->setDefault('payment_method_types', [])
            ->setAllowedTypes('payment_method_types', 'string[]')
            // shown above the pay button, e.g. test card details on a demo shop
            ->setDefault('submit_message', null)
            ->setAllowedTypes('submit_message', ['null', 'string']);

        return $resolver;
    }

    public function getName(): string
    {
        return 'Stripe';
    }

    public function startPayment(OrderAgentInterface $orderAgent, PriceInterface $price, AbstractRequest $config): StartPaymentResponseInterface
    {
        $returnUrl = $config['return_url'] ?? null;
        if (!is_string($returnUrl) || $returnUrl === '') {
            throw new \InvalidArgumentException('StripeCheckout needs a "return_url" in the start payment request.');
        }
        $internalId = (string) $orderAgent->getCurrentPendingPaymentInfo()?->getInternalPaymentId();
        if ($internalId === '') {
            throw new \LogicException('Start the order payment (initOrderPayment) before StripeCheckout.');
        }

        $order = $orderAgent->getOrder();
        $currency = strtoupper($price->getCurrency()->getShortName());
        $glue = str_contains($returnUrl, '?') ? '&' : '?';
        $params = [
            'mode' => 'payment',
            'client_reference_id' => $internalId,
            'metadata' => ['internal_id' => $internalId, 'order' => (string) $order->getOrdernumber()],
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => strtolower($currency),
                    'unit_amount' => $this->toMinorUnits($price, $currency),
                    'product_data' => ['name' => $this->describe($order)],
                ],
            ]],
            // Stripe fills in {CHECKOUT_SESSION_ID} itself
            'success_url' => $returnUrl . $glue . 'internal_id=' . rawurlencode($internalId) . '&session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => $returnUrl . $glue . 'internal_id=' . rawurlencode($internalId) . '&' . self::CANCEL_PARAM . '=1',
        ];
        if ($this->submitMessage) {
            $params['custom_text'] = ['submit' => ['message' => $this->submitMessage]];
        }
        if ($this->paymentMethodTypes) {
            $params['payment_method_types'] = $this->paymentMethodTypes;
        }
        if ($order->getCustomerEmail()) {
            $params['customer_email'] = $order->getCustomerEmail();
        }

        $session = $this->request('POST', '/v1/checkout/sessions', $params);

        return new UrlResponse($order, (string) $session['url']);
    }

    public function handleResponse(StatusInterface|array $response): StatusInterface
    {
        if ($response instanceof StatusInterface) {
            return $response;
        }

        $internalId = (string) ($response['internal_id'] ?? '');
        if ($internalId === '') {
            throw new \InvalidArgumentException('The payment response has no "internal_id".');
        }
        if (!empty($response[self::CANCEL_PARAM])) {
            return new Status($internalId, '', 'Stripe payment cancelled', StatusInterface::STATUS_CANCELLED);
        }

        $sessionId = (string) ($response['session_id'] ?? '');
        if (!preg_match('/^cs_[A-Za-z0-9_]+$/', $sessionId)) {
            throw new \InvalidArgumentException('The payment response has no valid Stripe "session_id".');
        }
        $session = $this->request('GET', '/v1/checkout/sessions/' . $sessionId);
        if (($session['client_reference_id'] ?? null) !== $internalId) {
            throw new \RuntimeException('The Stripe session belongs to another payment.');
        }

        $paid = in_array($session['payment_status'] ?? '', ['paid', 'no_payment_required'], true);
        $paymentIntent = (string) ($session['payment_intent'] ?? '');
        $this->authorizedData = [
            'session_id' => $sessionId,
            'payment_intent' => $paymentIntent,
            'amount' => $session['amount_total'] ?? null,
            'currency' => $session['currency'] ?? null,
        ];

        return new Status(
            $internalId,
            $paymentIntent,
            $paid ? 'Stripe payment received' : 'Stripe payment not completed (' . ($session['payment_status'] ?? 'unknown') . ')',
            $paid ? StatusInterface::STATUS_CLEARED : StatusInterface::STATUS_CANCELLED,
            ['stripe_session_id' => $sessionId, 'stripe_payment_intent' => $paymentIntent]
        );
    }

    public function getAuthorizedData(): array
    {
        return $this->authorizedData;
    }

    public function setAuthorizedData(array $authorizedData): void
    {
        $this->authorizedData = $authorizedData;
    }

    /** Checkout captures right away, so there is nothing left to collect. */
    public function executeDebit(?PriceInterface $price = null, ?string $reference = null): StatusInterface
    {
        $reference ??= (string) ($this->authorizedData['payment_intent'] ?? '');

        return new Status($reference, $reference, 'Stripe payment already captured', StatusInterface::STATUS_CLEARED);
    }

    public function executeCredit(PriceInterface $price, string $reference, string $transactionId): StatusInterface
    {
        $currency = strtoupper($price->getCurrency()->getShortName());
        $refund = $this->request('POST', '/v1/refunds', [
            'payment_intent' => $reference,
            'amount' => $this->toMinorUnits($price, $currency),
            'metadata' => ['transaction_id' => $transactionId],
        ]);

        return new Status(
            $transactionId,
            (string) ($refund['id'] ?? ''),
            'Stripe refund ' . ($refund['status'] ?? ''),
            in_array($refund['status'] ?? '', ['succeeded', 'pending'], true) ? StatusInterface::STATUS_CLEARED : StatusInterface::STATUS_CANCELLED
        );
    }

    private function toMinorUnits(PriceInterface $price, string $currency): int
    {
        return in_array($currency, self::ZERO_DECIMAL, true)
            ? (int) $price->getAmount()->asString(0)
            : (int) str_replace('.', '', $price->getAmount()->asString(2));
    }

    private function describe(AbstractOrder $order): string
    {
        return trim('Order ' . $order->getOrdernumber());
    }

    /**
     * @return array<string, mixed>
     */
    private function request(string $method, string $path, array $params = []): array
    {
        $options = ['auth_bearer' => $this->secretKey];
        if ($params) {
            // Stripe takes form data with bracketed keys
            $options['body'] = http_build_query($params, '', '&', PHP_QUERY_RFC1738);
            $options['headers'] = ['Content-Type' => 'application/x-www-form-urlencoded'];
        }
        $response = $this->httpClient->request($method, $this->apiBase . $path, $options);
        $data = $response->toArray(false);
        if ($response->getStatusCode() >= 400) {
            throw new \RuntimeException('Stripe: ' . ($data['error']['message'] ?? 'request failed with HTTP ' . $response->getStatusCode()));
        }

        return $data;
    }
}
