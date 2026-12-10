<?php

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\CartManager\Cart\Listing;

/**
 * @internal
 *
 * @property \Catlyn\EcommerceBundle\CartManager\Cart\Listing $model
 */
class Dao extends \Catlyn\Model\Listing\Dao\AbstractDao
{
    protected string $cartClass = '\Catlyn\EcommerceBundle\CartManager\Cart';

    public function load(): array
    {
        $carts = [];
        $cartIds = $this->db->fetchFirstColumn(
            'SELECT id FROM '
            . \Catlyn\EcommerceBundle\CartManager\Cart\Dao::TABLE_NAME
            . $this->getCondition() . $this->getOrder() . $this->getOffsetLimit(),
            $this->model->getConditionVariables(),
            $this->model->getConditionVariableTypes(),
        );

        foreach ($cartIds as $id) {
            $carts[] = call_user_func([$this->getCartClass(), 'getById'], $id);
        }

        $this->model->setCarts($carts);

        return $carts;
    }

    public function getTotalCount(): int
    {
        try {
            return (int) $this->db->fetchOne(
                'SELECT COUNT(*) FROM `'
                . \Catlyn\EcommerceBundle\CartManager\Cart\Dao::TABLE_NAME
                . '`' . $this->getCondition(),
                $this->model->getConditionVariables(),
                $this->model->getConditionVariableTypes(),
            );
        } catch (\Exception $e) {
            return 0;
        }
    }

    public function setCartClass(string $cartClass): void
    {
        $this->cartClass = $cartClass;
    }

    public function getCartClass(): string
    {
        return $this->cartClass;
    }
}
