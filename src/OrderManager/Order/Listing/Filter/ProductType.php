<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\OrderManager\Order\Listing\Filter;

use Catlyn\EcommerceBundle\OrderManager\OrderListFilterInterface;
use Catlyn\EcommerceBundle\OrderManager\OrderListInterface;

class ProductType implements OrderListFilterInterface
{
    protected array $types = [];

    public function apply(OrderListInterface $orderList): static
    {
        $types = [];
        $orderList->joinOrderItemObjects();

        $db = \Catlyn\Db::get();
        foreach ($this->getTypes() as $type) {
            $types[] = $db->quote($type);
        }
        $queryBuilder = $orderList->getQueryBuilder();
        $condition = 'orderItemObjects.className IN (' . implode(',', $types) . ')';
        $queryBuilder->andWhere($condition);

        return $this;
    }

    public function getTypes(): array
    {
        return $this->types;
    }

    public function setTypes(array $types): static
    {
        $this->types = $types;

        return $this;
    }
}
