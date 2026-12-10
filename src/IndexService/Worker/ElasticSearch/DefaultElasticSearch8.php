<?php

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\IndexService\Worker\ElasticSearch;

/**
 *  Use this for ES Version = 8
 */
class DefaultElasticSearch8 extends AbstractElasticSearch
{
    public function getProductList(): \Catlyn\EcommerceBundle\IndexService\ProductList\ElasticSearch\DefaultElasticSearch8
    {
        return new \Catlyn\EcommerceBundle\IndexService\ProductList\ElasticSearch\DefaultElasticSearch8($this->tenantConfig);
    }
}
