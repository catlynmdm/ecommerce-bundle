<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\OfferTool;

use Catlyn\EcommerceBundle\CartManager\CartInterface;
use Catlyn\EcommerceBundle\CartManager\CartItemInterface;

interface ServiceInterface
{
    const DISCOUNT_TYPE_PERCENT = 'percent';

    const DISCOUNT_TYPE_AMOUNT = 'amount';

    /**
     * @param CartItemInterface[] $excludeItems
     *
     */
    public function createNewOfferFromCart(CartInterface $cart, array $excludeItems = []): AbstractOffer;

    public function updateOfferFromCart(AbstractOffer $offer, CartInterface $cart, array $excludeItems = []): AbstractOffer;

    public function updateTotalPriceOfOffer(AbstractOffer $offer): AbstractOffer;

    /**
     *
     * @return AbstractOffer[]
     */
    public function getOffersForCart(CartInterface $cart): array;

    public function getNewOfferItemObject(): AbstractOfferItem;
}
