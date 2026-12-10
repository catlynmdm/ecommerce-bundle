<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\IndexService\Worker;

use Catlyn\EcommerceBundle\IndexService\Config\ConfigInterface;
use Catlyn\EcommerceBundle\IndexService\ProductList\ProductListInterface;
use Catlyn\EcommerceBundle\Model\IndexableInterface;

/**
 * Interface for IndexService workers
 */
interface WorkerInterface
{
    const MULTISELECT_DELIMITER = '#;#';

    /**
     * returns all attributes marked as general search attributes for full text search
     *
     */
    public function getGeneralSearchAttributes(): array;

    /**
     * creates or updates necessary index structures (like database tables and so on)
     *
     */
    public function createOrUpdateIndexStructures(): void;

    /**
     * deletes given element from index
     *
     *
     */
    public function deleteFromIndex(IndexableInterface $object): void;

    /**
     * updates given element in index
     *
     *
     */
    public function updateIndex(IndexableInterface $object): void;

    /**
     * returns all index attributes
     *
     *
     */
    public function getIndexAttributes(bool $considerHideInFieldList = false): array;

    /**
     * returns all filter groups
     *
     */
    public function getAllFilterGroups(): array;

    /**
     * retruns all index attributes for a given filter group
     *
     *
     */
    public function getIndexAttributesByFilterGroup(string $filterGroup): array;

    /**
     * returns current tenant configuration
     *
     */
    public function getTenantConfig(): ConfigInterface;

    /**
     * returns product list implementation valid and configured for this worker/tenant
     *
     */
    public function getProductList(): ProductListInterface;
}
