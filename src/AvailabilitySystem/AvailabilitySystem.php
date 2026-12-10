<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\AvailabilitySystem;

use Catlyn\EcommerceBundle\Model\CheckoutableInterface;

class AvailabilitySystem implements AvailabilitySystemInterface
{
    public function getAvailabilityInfo(CheckoutableInterface $product, int $quantityScale = 1, ?array $products = null): Availability|AvailabilityInterface
    {
        return new Availability($product, true);
    }
}
