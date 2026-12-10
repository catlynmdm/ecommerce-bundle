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
use Catlyn\EcommerceBundle\PaymentManager\Payment\TestPayment;
use Catlyn\EcommerceBundle\PaymentManager\StatusInterface;
use Catlyn\EcommerceBundle\PaymentManager\V7\Payment\StartPaymentRequest\AbstractRequest;
use Catlyn\EcommerceBundle\PaymentManager\V7\Payment\StartPaymentResponse\UrlResponse;
use Catlyn\EcommerceBundle\PriceSystem\Price;
use Catlyn\EcommerceBundle\Type\Decimal;
use Catlyn\Tests\Support\Test\TestCase;

class TestPaymentTest extends TestCase
{
    public function testStartPaymentRedirectsToTheReturnUrl(): void
    {
        $paymentInfo = $this->createMock(AbstractPaymentInformation::class);
        $paymentInfo->method('getInternalPaymentId')->willReturn('payment_12-34');
        $agent = $this->createMock(OrderAgentInterface::class);
        $agent->method('getCurrentPendingPaymentInfo')->willReturn($paymentInfo);
        $agent->method('getOrder')->willReturn($this->createMock(AbstractOrder::class));

        $response = (new TestPayment())->startPayment(
            $agent,
            new Price(Decimal::create('49.90'), new Currency('EUR')),
            new AbstractRequest(['return_url' => 'https://shop.test/checkout/paid?step=3'])
        );

        $this->assertInstanceOf(UrlResponse::class, $response);
        $this->assertSame('https://shop.test/checkout/paid?step=3&internal_id=payment_12-34&amount=49.90&currency=EUR', $response->getUrl());
    }

    public function testStartPaymentNeedsAReturnUrl(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new TestPayment())->startPayment(
            $this->createMock(OrderAgentInterface::class),
            new Price(Decimal::create(1), new Currency('EUR')),
            new AbstractRequest()
        );
    }

    public function testHandleResponseAuthorizesOrCancels(): void
    {
        $payment = new TestPayment();

        $status = $payment->handleResponse(['internal_id' => 'payment_12-34', 'amount' => '49.90']);
        $this->assertSame(StatusInterface::STATUS_AUTHORIZED, $status->getStatus());
        $this->assertSame('payment_12-34', $status->getInternalPaymentId());
        $this->assertStringStartsWith('TEST-', $status->getPaymentReference());
        $this->assertSame($status->getPaymentReference(), $payment->getAuthorizedData()['reference']);

        $cancelled = $payment->handleResponse(['internal_id' => 'payment_12-34', TestPayment::STATUS_PARAM => 'cancelled']);
        $this->assertSame(StatusInterface::STATUS_CANCELLED, $cancelled->getStatus());

        $this->assertSame(StatusInterface::STATUS_CLEARED, $payment->executeDebit()->getStatus());
    }

    public function testHandleResponseNeedsThePaymentId(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new TestPayment())->handleResponse([]);
    }
}
