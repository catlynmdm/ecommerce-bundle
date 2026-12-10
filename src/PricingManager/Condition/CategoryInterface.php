<?php
declare(strict_types=1);

/**
 * Pimcore
 *
 * This source file is available under two different licenses:
 * - GNU General Public License version 3 (GPLv3)
 * - Pimcore Commercial License (PCL)
 * Full copyright and license information is available in
 * LICENSE.md which is distributed with this source code.
 *
 *  @copyright  Copyright (c) Pimcore GmbH (http://www.pimcore.org)
 *  @license    http://www.pimcore.org/license     GPLv3 and PCL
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
