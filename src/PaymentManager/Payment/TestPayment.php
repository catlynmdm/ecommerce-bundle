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

use Catlyn\EcommerceBundle\OrderManager\OrderAgentInterface;
use Catlyn\EcommerceBundle\PaymentManager\Status;
use Catlyn\EcommerceBundle\PaymentManager\StatusInterface;
use Catlyn\EcommerceBundle\PaymentManager\V7\Payment\StartPaymentRequest\AbstractRequest;
use Catlyn\EcommerceBundle\PaymentManager\V7\Payment\StartPaymentResponse\StartPaymentResponseInterface;
use Catlyn\EcommerceBundle\PaymentManager\V7\Payment\StartPaymentResponse\UrlResponse;
use Catlyn\EcommerceBundle\PriceSystem\PriceInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * A payment provider for development and demo shops: no money moves. startPayment() sends the
 * customer straight to the "return_url" of the request; handleResponse() authorizes the payment
 * unless the response says test_status=cancelled. Never configure it in a live shop.
 */
class TestPayment extends AbstractPayment
{
    public const STATUS_PARAM = 'test_status';

    private array $authorizedData = [];

    public function __construct(array $options = [])
    {
        $this->processOptions($this->configureOptions(new OptionsResolver())->resolve($options));
    }

    public function getName(): string
    {
        return 'Test';
    }

    public function startPayment(OrderAgentInterface $orderAgent, PriceInterface $price, AbstractRequest $config): StartPaymentResponseInterface
    {
        $returnUrl = $config['return_url'] ?? null;
        if (!is_string($returnUrl) || $returnUrl === '') {
            throw new \InvalidArgumentException('TestPayment needs a "return_url" in the start payment request.');
        }

        $paymentInfo = $orderAgent->getCurrentPendingPaymentInfo();
        $query = http_build_query([
            'internal_id' => $paymentInfo?->getInternalPaymentId(),
            'amount' => $price->getAmount()->asString(2),
            'currency' => $price->getCurrency()->getShortName(),
        ]);

        return new UrlResponse($orderAgent->getOrder(), $returnUrl . (str_contains($returnUrl, '?') ? '&' : '?') . $query);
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

        $cancelled = ($response[self::STATUS_PARAM] ?? '') === 'cancelled';
        $reference = 'TEST-' . strtoupper(bin2hex(random_bytes(5)));
        $this->authorizedData = ['reference' => $reference, 'amount' => $response['amount'] ?? null];

        return new Status(
            $internalId,
            $reference,
            $cancelled ? 'Test payment cancelled' : 'Test payment authorized',
            $cancelled ? StatusInterface::STATUS_CANCELLED : StatusInterface::STATUS_AUTHORIZED,
            ['test_reference' => $reference]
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

    public function executeDebit(?PriceInterface $price = null, ?string $reference = null): StatusInterface
    {
        return $this->cleared($reference ?? (string) ($this->authorizedData['reference'] ?? ''), 'Test payment cleared');
    }

    public function executeCredit(PriceInterface $price, string $reference, string $transactionId): StatusInterface
    {
        return $this->cleared($reference, 'Test payment refunded');
    }

    private function cleared(string $reference, string $message): StatusInterface
    {
        return new Status($reference, $reference, $message, StatusInterface::STATUS_CLEARED);
    }
}
