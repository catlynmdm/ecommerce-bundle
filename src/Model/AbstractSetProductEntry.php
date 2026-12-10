<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\Model;

/**
 * Class for product entry of a set product - container for product and quantity
 */
class AbstractSetProductEntry
{
    private int $quantity;

    private CheckoutableInterface $product;

    public function __construct(CheckoutableInterface $product, int $quantity = 1)
    {
        $this->product = $product;
        $this->quantity = $quantity;
    }

    public function setProduct(CheckoutableInterface $product): void
    {
        $this->product = $product;
    }

    public function getProduct(): CheckoutableInterface
    {
        return $this->product;
    }

    public function setQuantity(int $quantity): void
    {
        $this->quantity = $quantity;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    /**
     * returns id of set product
     *
     */
    public function getId(): int
    {
        return $this->getProduct()->getId();
    }
}
