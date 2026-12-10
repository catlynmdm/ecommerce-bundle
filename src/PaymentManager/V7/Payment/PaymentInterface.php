<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\PaymentManager\V7\Payment;

use Catlyn\EcommerceBundle\OrderManager\OrderAgentInterface;
use Catlyn\EcommerceBundle\PaymentManager\StatusInterface;
use Catlyn\EcommerceBundle\PaymentManager\V7\Payment\StartPaymentRequest\AbstractRequest;
use Catlyn\EcommerceBundle\PaymentManager\V7\Payment\StartPaymentResponse\StartPaymentResponseInterface;
use Catlyn\EcommerceBundle\PriceSystem\PriceInterface;

interface PaymentInterface
{
    public function getName(): string;

    /**
     * Starts payment
     */
    public function startPayment(OrderAgentInterface $orderAgent, PriceInterface $price, AbstractRequest $config): StartPaymentResponseInterface;

    /**
     * Handles response of payment provider and creates payment status object
     */
    public function handleResponse(StatusInterface|array $response): StatusInterface;

    /**
     * Returns the authorized data from payment provider
     */
    public function getAuthorizedData(): array;

    /**
     * Set authorized data from payment provider
     */
    public function setAuthorizedData(array $authorizedData): void;

    /**
     * Executes payment
     */
    public function executeDebit(?PriceInterface $price = null, ?string $reference = null): StatusInterface;

    /**
     * Executes credit
     */
    public function executeCredit(PriceInterface $price, string $reference, string $transactionId): StatusInterface;

    /**
     * returns configuration key in yml configuration file
     */
    public function getConfigurationKey(): string;
}
