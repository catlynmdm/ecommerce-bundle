<?php

declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\CartManager\CartPriceModificator;

use Catlyn\EcommerceBundle\Type\Decimal;

/**
 * Special interface for price modifications added by discount pricing rules for carts
 */
interface DiscountInterface extends CartPriceModificatorInterface
{
    public function setAmount(Decimal $amount): DiscountInterface;

    public function getAmount(): Decimal;
}
