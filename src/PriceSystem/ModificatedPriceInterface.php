<?php

declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\PriceSystem;

use Catlyn\EcommerceBundle\PricingManager\RuleInterface;

/**
 * Interface for prices returned by price modifcators
 */
interface ModificatedPriceInterface extends PriceInterface
{
    public function getDescription(): string;

    public function getRule(): ?RuleInterface;
}
