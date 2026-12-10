<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\OrderManager\Order\Listing\Filter;

use Catlyn\EcommerceBundle\OrderManager\OrderListFilterInterface;
use Catlyn\EcommerceBundle\OrderManager\OrderListInterface;
use Catlyn\Model\Element\ElementInterface;

class CustomerObject implements OrderListFilterInterface
{
    protected ElementInterface $customer;

    public function __construct(ElementInterface $customer)
    {
        $this->customer = $customer;
    }

    public function apply(OrderListInterface $orderList): static
    {
        $orderList->addCondition('order.customer__id = ?', (string) $this->customer->getId());

        return $this;
    }
}
