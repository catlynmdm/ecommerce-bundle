<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\Tests\PaymentManager;

use Catlyn\EcommerceBundle\Model\AbstractOrder;
use Catlyn\EcommerceBundle\Model\AbstractPaymentInformation;
use Catlyn\EcommerceBundle\Model\Currency;
use Catlyn\EcommerceBundle\OrderManager\OrderAgentInterface;
use Catlyn\EcommerceBundle\PaymentManager\Payment\StripeCheckout;
use Catlyn\EcommerceBundle\PaymentManager\StatusInterface;
use Catlyn\EcommerceBundle\PaymentManager\V7\Payment\StartPaymentRequest\AbstractRequest;
use Catlyn\EcommerceBundle\PaymentManager\V7\Payment\StartPaymentResponse\UrlResponse;
use Catlyn\EcommerceBundle\PriceSystem\Price;
use Catlyn\EcommerceBundle\Type\Decimal;
use Catlyn\Tests\Support\Test\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\JsonMockResponse;

class StripeCheckoutTest extends TestCase
{
    private array $requests = [];

    private function stripe(array $responses): StripeCheckout
    {
        $this->requests = [];
        $client = new MockHttpClient(function (string $method, string $url, array $options) use (&$responses) {
            $this->requests[] = ['method' => $method, 'url' => $url, 'body' => $options['body'] ?? '', 'headers' => $options['headers'] ?? []];

            return array_shift($responses);
        });

        return new StripeCheckout(['secret_key' => 'sk_test_x', 'submit_message' => 'Test mode'], $client);
    }

    private function agent(): OrderAgentInterface
    {
        $paymentInfo = $this->createMock(AbstractPaymentInformation::class);
        $paymentInfo->method('getInternalPaymentId')->willReturn('payment_12-34');
        $order = $this->createMock(AbstractOrder::class);
        $order->method('getOrdernumber')->willReturn('ord_1');
        $agent = $this->createMock(OrderAgentInterface::class);
        $agent->method('getCurrentPendingPaymentInfo')->willReturn($paymentInfo);
        $agent->method('getOrder')->willReturn($order);

        return $agent;
    }

    public function testStartPaymentCreatesACheckoutSession(): void
    {
        $stripe = $this->stripe([new JsonMockResponse(['id' => 'cs_test_1', 'url' => 'https://checkout.stripe.com/c/pay/cs_test_1'])]);

        $response = $stripe->startPayment(
            $this->agent(),
            new Price(Decimal::create('1033.99'), new Currency('EUR')),
            new AbstractRequest(['return_url' => 'https://shop.test/checkout/paid'])
        );

        $this->assertInstanceOf(UrlResponse::class, $response);
        $this->assertSame('https://checkout.stripe.com/c/pay/cs_test_1', $response->getUrl());
        $this->assertSame('POST', $this->requests[0]['method']);
        $this->assertSame('https://api.stripe.com/v1/checkout/sessions', $this->requests[0]['url']);
        parse_str($this->requests[0]['body'], $body);
        $this->assertSame('payment_12-34', $body['client_reference_id']);
        $this->assertSame('103399', $body['line_items'][0]['price_data']['unit_amount']);
        $this->assertSame('eur', $body['line_items'][0]['price_data']['currency']);
        $this->assertSame('Test mode', $body['custom_text']['submit']['message']);
        $this->assertSame('https://shop.test/checkout/paid?internal_id=payment_12-34&session_id={CHECKOUT_SESSION_ID}', $body['success_url']);
        $this->assertStringContainsString(StripeCheckout::CANCEL_PARAM . '=1', $body['cancel_url']);
        $this->assertContains('Authorization: Bearer sk_test_x', $this->requests[0]['headers']);
    }

    public function testHandleResponseReadsThePaidSession(): void
    {
        $stripe = $this->stripe([new JsonMockResponse([
            'id' => 'cs_test_1', 'client_reference_id' => 'payment_12-34', 'payment_status' => 'paid',
            'payment_intent' => 'pi_1', 'amount_total' => 103399, 'currency' => 'eur',
        ])]);

        $status = $stripe->handleResponse(['internal_id' => 'payment_12-34', 'session_id' => 'cs_test_1']);

        $this->assertSame(StatusInterface::STATUS_CLEARED, $status->getStatus());
        $this->assertSame('pi_1', $status->getPaymentReference());
        $this->assertSame('https://api.stripe.com/v1/checkout/sessions/cs_test_1', $this->requests[0]['url']);
        $this->assertSame('pi_1', $stripe->getAuthorizedData()['payment_intent']);
    }

    public function testUnpaidOrCancelledSessionsAreNotCommitted(): void
    {
        $stripe = $this->stripe([new JsonMockResponse(['client_reference_id' => 'payment_12-34', 'payment_status' => 'unpaid'])]);
        $this->assertSame(StatusInterface::STATUS_CANCELLED, $stripe->handleResponse(['internal_id' => 'payment_12-34', 'session_id' => 'cs_test_1'])->getStatus());

        $cancelled = $this->stripe([])->handleResponse(['internal_id' => 'payment_12-34', StripeCheckout::CANCEL_PARAM => '1']);
        $this->assertSame(StatusInterface::STATUS_CANCELLED, $cancelled->getStatus());
    }

    public function testASessionOfAnotherPaymentIsRejected(): void
    {
        $stripe = $this->stripe([new JsonMockResponse(['client_reference_id' => 'payment_99', 'payment_status' => 'paid'])]);

        $this->expectException(\RuntimeException::class);
        $stripe->handleResponse(['internal_id' => 'payment_12-34', 'session_id' => 'cs_test_1']);
    }

    public function testStripeErrorsAreReported(): void
    {
        $stripe = $this->stripe([new JsonMockResponse(['error' => ['message' => 'Invalid API Key provided']], ['http_code' => 401])]);

        $this->expectExceptionMessage('Stripe: Invalid API Key provided');
        $stripe->handleResponse(['internal_id' => 'payment_12-34', 'session_id' => 'cs_test_1']);
    }
}
