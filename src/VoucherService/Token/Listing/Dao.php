<?php

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\VoucherService\Token\Listing;

use Catlyn\EcommerceBundle\VoucherService\Token\Listing;

/**
 * @internal
 *
 * @property Listing $model
 */
class Dao extends \Catlyn\Model\Listing\Dao\AbstractDao
{
    public function load(): array
    {
        $tokens = [];

        $unitIds = $this->db->fetchAllAssociative('SELECT * FROM ' .
            \Catlyn\EcommerceBundle\VoucherService\Token\Dao::TABLE_NAME .
              $this->getCondition() .
              $this->getOrder() .
              $this->getOffsetLimit(),
            $this->model->getConditionVariables(),
            $this->model->getConditionVariableTypes()
        );

        foreach ($unitIds as $row) {
            $item = new \Catlyn\EcommerceBundle\VoucherService\Token();
            $item->getDao()->assignVariablesToModel($row);
            $tokens[] = $item;
        }

        $this->model->setTokens($tokens);

        return $tokens;
    }

    public function getTotalCount(): int
    {
        try {
            return (int)$this->db->fetchOne(
                'SELECT COUNT(*) as amount FROM ' .
                \Catlyn\EcommerceBundle\VoucherService\Token\Dao::TABLE_NAME .
                $this->getCondition(),
                $this->model->getConditionVariables(),
                $this->model->getConditionVariableTypes(),
            );
        } catch (\Exception $e) {
            return 0;
        }
    }
}
