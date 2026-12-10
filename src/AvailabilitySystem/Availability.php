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

class Availability implements AvailabilityInterface
{
    private CheckoutableInterface $product;

    private bool $available;

    public function __construct(CheckoutableInterface $product, bool $available)
    {
        $this->product = $product;
        $this->available = $available;
    }

    public function getProduct(): CheckoutableInterface
    {
        return $this->product;
    }

    public function getAvailable(): bool
    {
        return $this->available;
    }
}
