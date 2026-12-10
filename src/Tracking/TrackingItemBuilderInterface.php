<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\Tracking;

use Catlyn\EcommerceBundle\CartManager\CartInterface;
use Catlyn\EcommerceBundle\Model\AbstractOrder;
use Catlyn\EcommerceBundle\Model\AbstractOrderItem;
use Catlyn\EcommerceBundle\Model\ProductInterface;

interface TrackingItemBuilderInterface
{
    /**
     * Build a product view object
     *
     *
     */
    public function buildProductViewItem(ProductInterface $product): ProductAction;

    /**
     * Build a product action item object
     *
     *
     */
    public function buildProductActionItem(ProductInterface $product, int $quantity = 1): ProductAction;

    /**
     * Build a product impression object
     *
     *
     */
    public function buildProductImpressionItem(ProductInterface $product, string $list = 'default'): ProductImpression;

    /**
     * Build a checkout transaction object
     *
     *
     */
    public function buildCheckoutTransaction(AbstractOrder $order): Transaction;

    /**
     * Build checkout items
     *
     *
     * @return ProductAction[]
     */
    public function buildCheckoutItems(AbstractOrder $order): array;

    /**
     * Build checkout items by cart
     *
     *
     * @return ProductAction[]
     */
    public function buildCheckoutItemsByCart(CartInterface $cart): array;

    /**
     * Build a checkout item object
     *
     *
     */
    public function buildCheckoutItem(AbstractOrder $order, AbstractOrderItem $orderItem): ProductAction;
}
