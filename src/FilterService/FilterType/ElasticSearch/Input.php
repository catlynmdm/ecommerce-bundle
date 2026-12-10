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

use Catlyn\EcommerceBundle\Exception\InvalidConfigException;
use Catlyn\EcommerceBundle\FilterService\FilterType\AbstractFilterType;
use Catlyn\EcommerceBundle\IndexService\ProductList\ProductListInterface;
use Catlyn\EcommerceBundle\Model\AbstractFilterDefinitionType;
use Catlyn\Model\DataObject\Fieldcollection\Data\FilterInputfield;

/**
 * @deprecated This class will be moved to the SearchIndex namespace in version 2.0.0.
 */
class Input extends \Catlyn\EcommerceBundle\FilterService\FilterType\Input
{
    public function addCondition(AbstractFilterDefinitionType $filterDefinition, ProductListInterface $productList, array $currentFilter, array $params, bool $isPrecondition = false): array
    {
        $field = $this->getField($filterDefinition);

        if (!$filterDefinition instanceof FilterInputfield) {
            throw new InvalidConfigException('invalid config');
        }
        $preSelect = $filterDefinition->getPreSelect();

        $value = $params[$field] ?? null;
        $isReload = $params['is_reload'] ?? null;

        if ($value == AbstractFilterType::EMPTY_STRING) {
            $value = null;
        } elseif (empty($value) && !$isReload) {
            $value = $preSelect;
        }

        if (is_string($value)) {
            $value = trim($value);
        }

        $currentFilter[$field] = $value;

        if (!empty($value)) {
            $value = '.*"' . $value .  '".*';
            $productList->addCondition(['regexp' => ['attributes.' . $field => $value]], $field);
        }

        return $currentFilter;
    }
}
