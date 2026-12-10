<?php

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\VoucherService\Statistic;

use Catlyn\Model\Exception\NotFoundException;

/**
 * @internal
 */
class Dao extends \Catlyn\Model\Dao\AbstractDao
{
    const TABLE_NAME = 'ecommerceframework_vouchertoolkit_statistics';

    public function __construct()
    {
        $this->db = \Catlyn\Db::get();
    }

    /**
     *
     *
     * @throws NotFoundException
     */
    public function getById(int $id): bool|string
    {
        $result = $this->db->fetchOne('SELECT * FROM ' . self::TABLE_NAME . ' WHERE id = ? GROUP BY date', [$id]);
        if (empty($result)) {
            throw new NotFoundException('Statistic with id ' . $id . ' not found.');
        }
        $this->assignVariablesToModel($result);

        return $result;
    }
}
