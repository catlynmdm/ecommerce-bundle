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

use Catlyn\EcommerceBundle\Model\IndexableInterface;

/**
 * Interface for IndexService workers which support batch processing of index data preparation and index updating
 */
interface BatchProcessingWorkerInterface extends WorkerInterface
{
    /**
     * fills queue based on path
     *
     */
    public function fillupPreparationQueue(IndexableInterface $object): void;

    /**
     * prepare data for index creation and store is in store table
     *
     *
     * @return array returns the processed subobjects that can be used for the index update.
     */
    public function prepareDataForIndex(IndexableInterface $object): array;

    /**
     * resets the store table by marking all items as "in preparation", so items in store will be regenerated
     *
     */
    public function resetPreparationQueue(): void;

    /**
     * resets the store table to initiate a re-indexing
     *
     */
    public function resetIndexingQueue(): void;
}
