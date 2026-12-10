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

use Catlyn\EcommerceBundle\CartManager\CartInterface;
use Catlyn\EcommerceBundle\PriceSystem\ModificatedPriceInterface;
use Catlyn\EcommerceBundle\PriceSystem\PriceInterface;

interface CartPriceModificatorInterface
{
    public function getName(): string;

    /**
     * function which modifies the current sub total price
     *
     * @param PriceInterface $currentSubTotal - current sub total which is modified and returned
     * @param CartInterface $cart - cart
     *
     */
    public function modify(PriceInterface $currentSubTotal, CartInterface $cart): ?ModificatedPriceInterface;
}
