<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\IndexService\Config;

/**
 * Interface for IndexService Tenant Configurations using mysql as index
 */
interface MysqlConfigInterface extends ConfigInterface
{
    /**
     * returns table name of product index
     *
     */
    public function getTablename(): string;

    /**
     * returns table name of product index reations
     *
     */
    public function getRelationTablename(): string;

    /**
     * return table name of product index tenant relations for subtenants
     *
     */
    public function getTenantRelationTablename(): string;

    /**
     * return join statement in case of subtenants
     *
     */
    public function getJoins(): string;

    /**
     * returns additional condition in case of subtenants
     *
     */
    public function getCondition(): string;
}
