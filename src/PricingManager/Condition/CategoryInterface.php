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

use Catlyn\EcommerceBundle\Model\AbstractCategory;
use Catlyn\EcommerceBundle\PricingManager\ConditionInterface;

interface CategoryInterface extends ConditionInterface
{
    /**
     * @param AbstractCategory[] $categories
     *
     */
    public function setCategories(array $categories): CategoryInterface;

    /**
     * @return AbstractCategory[]
     */
    public function getCategories(): array;
}
