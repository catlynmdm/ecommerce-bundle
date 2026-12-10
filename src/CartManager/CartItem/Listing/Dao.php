<?php

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\CartManager\CartItem\Listing;

/**
 * @internal
 *
 * @property \Catlyn\EcommerceBundle\CartManager\CartItem\Listing $model
 */
class Dao extends \Catlyn\Model\Listing\Dao\AbstractDao
{
    protected string $className = '\Catlyn\EcommerceBundle\CartManager\CartItem';

    public function load(): array
    {
        $items = [];
        $cartItems = $this->db->fetchAllAssociative(
            'SELECT cartid, itemKey, parentItemKey FROM '
            . \Catlyn\EcommerceBundle\CartManager\CartItem\Dao::TABLE_NAME
            . $this->getCondition() . $this->getOrder() . $this->getOffsetLimit(),
            $this->model->getConditionVariables(),
            $this->model->getConditionVariableTypes(),
        );

        foreach ($cartItems as $item) {
            $items[] = call_user_func([$this->getClassName(), 'getByCartIdItemKey'], $item['cartid'], $item['itemKey'], $item['parentItemKey']);
        }
        $this->model->setCartItems($items);

        return $items;
    }

    public function getTotalCount(): int
    {
        try {
            return (int)$this->db->fetchOne(
                'SELECT COUNT(*) FROM `'
                . \Catlyn\EcommerceBundle\CartManager\CartItem\Dao::TABLE_NAME
                . '`' . $this->getCondition(),
                $this->model->getConditionVariables(),
                $this->model->getConditionVariableTypes(),
            );
        } catch (\Exception $e) {
            return 0;
        }
    }

    public function getTotalAmount(): int
    {
        return (int)$this->db->fetchOne(
            'SELECT SUM(count) FROM `'
            . \Catlyn\EcommerceBundle\CartManager\CartItem\Dao::TABLE_NAME
            . '`' . $this->getCondition(),
            $this->model->getConditionVariables(),
            $this->model->getConditionVariableTypes(),
        );
    }

    public function setClassName(string $className): void
    {
        $this->className = $className;
    }

    public function getClassName(): string
    {
        return $this->className;
    }
}
