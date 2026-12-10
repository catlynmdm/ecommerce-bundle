<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\PricingManager\Condition;

use Catlyn\EcommerceBundle\Model\AbstractProduct;
use Catlyn\EcommerceBundle\PricingManager\ConditionInterface;

interface CatalogProductInterface extends ConditionInterface
{
    /**
     * @param AbstractProduct[] $products
     *
     */
    public function setProducts(array $products): CatalogProductInterface;

    /**
     * @return AbstractProduct[]
     */
    public function getProducts(): array;
}
