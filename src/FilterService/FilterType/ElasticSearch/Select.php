<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\FilterService\FilterType\ElasticSearch;

use Catlyn\EcommerceBundle\FilterService\FilterType\AbstractFilterType;
use Catlyn\EcommerceBundle\IndexService\ProductList\ProductListInterface;
use Catlyn\EcommerceBundle\Model\AbstractFilterDefinitionType;

/**
 * @deprecated This class will be moved to the SearchIndex namespace in version 2.0.0.
 */
class Select extends \Catlyn\EcommerceBundle\FilterService\FilterType\Select
{
    public function prepareGroupByValues(AbstractFilterDefinitionType $filterDefinition, ProductListInterface $productList): void
    {
        $productList->prepareGroupByValues($this->getField($filterDefinition), true);
    }

    public function addCondition(AbstractFilterDefinitionType $filterDefinition, ProductListInterface $productList, array $currentFilter, array $params, bool $isPrecondition = false): array
    {
        $field = $this->getField($filterDefinition);
        $preSelect = $this->getPreSelect($filterDefinition);

        $value = $params[$field] ?? null;
        $isReload = $params['is_reload'] ?? null;

        if ($value == AbstractFilterType::EMPTY_STRING) {
            $value = null;
        } elseif (empty($value) && !$isReload) {
            $value = $preSelect;
        }

        $value = trim((string)$value);
        $currentFilter[$field] = $value;

        if (!empty($value)) {
            $productList->addCondition(trim($value), $field);
        }

        return $currentFilter;
    }
}
