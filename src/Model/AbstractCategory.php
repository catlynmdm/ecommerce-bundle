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
 * Abstract base class for catlyn objects who should be used as product categories in the online shop framework
 */
class AbstractCategory extends \Catlyn\Model\DataObject\Concrete
{
    /**
     * defines if product is visible in product index queries for parent categories of product category.
     * e.g.
     *   football
     *     - shoes
     *     - shirts
     *
     * all products if category shoes or shirts are visible in queries for category football
     *
     */
    public function getOSProductsInParentCategoryVisible(): bool
    {
        return true;
    }
}
