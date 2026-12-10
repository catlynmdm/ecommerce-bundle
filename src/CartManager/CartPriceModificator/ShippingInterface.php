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
 * special interface for shipping price modifications - needed for pricing rule that remove shipping costs
 */
interface ShippingInterface extends CartPriceModificatorInterface
{
    public function setCharge(Decimal $charge): CartPriceModificatorInterface;

    public function getCharge(): Decimal;
}
