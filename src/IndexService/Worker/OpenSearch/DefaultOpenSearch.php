<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\IndexService\Worker\OpenSearch;

use Catlyn\EcommerceBundle\IndexService\ProductList\OpenSearch\DefaultOpenSearch as ProductList;
use Catlyn\EcommerceBundle\IndexService\ProductList\ProductListInterface;

class DefaultOpenSearch extends AbstractOpenSearch
{
    public function getProductList(): ProductListInterface
    {
        return new ProductList($this->tenantConfig);
    }
}
