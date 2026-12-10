<?php

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\CartManager\CartCheckoutData\Listing;

use Catlyn\EcommerceBundle\CartManager\CartCheckoutData;

/**
 * @internal
 *
 * @property CartCheckoutData\Listing $model
 */
class Dao extends \Catlyn\Model\Listing\Dao\AbstractDao
{
    public function load(): array
    {
        $items = [];

        $cartCheckoutDataItems = $this->db->fetchAllAssociative(
            'SELECT cartid, `key` FROM '
            . \Catlyn\EcommerceBundle\CartManager\CartCheckoutData\Dao::TABLE_NAME
            . $this->getCondition() . $this->getOrder() . $this->getOffsetLimit(),
            $this->model->getConditionVariables(),
            $this->model->getConditionVariableTypes(),
        );

        foreach ($cartCheckoutDataItems as $item) {
            $items[] = \Catlyn\EcommerceBundle\CartManager\CartCheckoutData::getByKeyCartId($item['key'], $item['cartid']);
        }
        $this->model->setCartCheckoutDataItems($items);

        return $items;
    }

    public function getTotalCount(): int
    {
        try {
            return (int)$this->db->fetchOne(
                'SELECT COUNT(*) FROM `'
                . \Catlyn\EcommerceBundle\CartManager\CartCheckoutData\Dao::TABLE_NAME
                . '`' . $this->getCondition(),
                $this->model->getConditionVariables(),
                $this->model->getConditionVariableTypes(),
            );
        } catch (\Exception $e) {
            return 0;
        }
    }
}
