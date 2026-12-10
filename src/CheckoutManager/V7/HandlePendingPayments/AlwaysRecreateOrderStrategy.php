<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\CheckoutManager\V7\HandlePendingPayments;

use Catlyn\EcommerceBundle\CartManager\CartInterface;
use Catlyn\EcommerceBundle\Model\AbstractOrder;
use Catlyn\EcommerceBundle\OrderManager\V7\OrderManagerInterface;

class AlwaysRecreateOrderStrategy implements HandlePendingPaymentsStrategyInterface
{
    public function handlePaymentNotAllowed(AbstractOrder $order, CartInterface $cart, OrderManagerInterface $orderManager): AbstractOrder
    {
        return $orderManager->recreateOrder($cart);
    }
}
