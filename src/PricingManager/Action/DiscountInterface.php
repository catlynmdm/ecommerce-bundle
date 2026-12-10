<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\PricingManager\Action;

use Catlyn\EcommerceBundle\PricingManager\ActionInterface;

interface DiscountInterface extends ActionInterface
{
    public function setAmount(float $amount): void;

    public function setPercent(float $percent): void;

    public function getAmount(): float;

    public function getPercent(): float;
}
