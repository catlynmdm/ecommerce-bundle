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
use Catlyn\EcommerceBundle\Exception\PaymentNotAllowedException;
use Catlyn\EcommerceBundle\Model\AbstractOrder;
use Catlyn\EcommerceBundle\OrderManager\V7\OrderManagerInterface;

class CancelPaymentOrRecreateOrderStrategy implements HandlePendingPaymentsStrategyInterface
{
    public function handlePaymentNotAllowed(AbstractOrder $order, CartInterface $cart, OrderManagerInterface $orderManager): AbstractOrder
    {
        if ($orderManager->orderNeedsUpdate($cart, $order)) {
            return $orderManager->recreateOrder($cart);
        } else {
            $orderAgent = $orderManager->createOrderAgent($order);
            $orderAgent->cancelStartedOrderPayment();

            if ($orderManager->cartHasPendingPayments($cart)) {
                throw new PaymentNotAllowedException(
                    'There are still pending payments after started payment was cancelled. Try recreate order.',
                    $order,
                    $cart,
                    $orderManager->orderNeedsUpdate($cart, $order)
                );
            } else {
                return $order;
            }
        }
    }
}
