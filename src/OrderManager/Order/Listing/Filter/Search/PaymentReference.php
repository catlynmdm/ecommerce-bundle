<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\OrderManager\Order\Listing\Filter\Search;

use Catlyn\EcommerceBundle\OrderManager\Order\Listing\Filter\AbstractSearch;
use Catlyn\EcommerceBundle\OrderManager\OrderListInterface;

class PaymentReference extends AbstractSearch
{
    protected function getConditionColumn(): string
    {
        return 'paymentInfo.paymentReference';
    }

    protected function getConditionValue(): string
    {
        $value = parent::getConditionValue();
        $value = ',' . $value . ',';

        return $value;
    }

    /**
     * Join paymentInfo
     *
     */
    protected function prepareApply(OrderListInterface $orderList): void
    {
        $orderList->joinPaymentInfo();
    }
}
