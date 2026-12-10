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

use Catlyn\EcommerceBundle\Model\AbstractOrder;
use Catlyn\Model\DataObject\Listing\Concrete;

interface RecurringPaymentInterface extends PaymentInterface
{
    /**
     * Payment supports recurring payment
     */
    public function isRecurringPaymentEnabled(): bool;

    public function setRecurringPaymentSourceOrderData(AbstractOrder $sourceOrder, object $paymentBrick): void;

    public function applyRecurringPaymentCondition(Concrete $orderListing, array $additionalParameters = []): void;
}
