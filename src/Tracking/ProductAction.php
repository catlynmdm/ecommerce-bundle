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

class ProductAction extends AbstractProductData
{
    protected float|int $quantity = 1;

    protected string $coupon = '';

    public function getQuantity(): float|int
    {
        return $this->quantity;
    }

    public function setQuantity(float|int $quantity): static
    {
        $this->quantity = $quantity;

        return $this;
    }

    public function getCoupon(): string
    {
        return $this->coupon;
    }

    public function setCoupon(string $coupon): static
    {
        $this->coupon = $coupon;

        return $this;
    }
}
