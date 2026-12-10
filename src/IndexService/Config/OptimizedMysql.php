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

use Catlyn\EcommerceBundle\IndexService\Worker\AbstractMockupCacheWorker;
use Catlyn\EcommerceBundle\IndexService\Worker\OptimizedMysql as OptimizedMysqlWorker;
use Catlyn\EcommerceBundle\IndexService\Worker\WorkerInterface;
use Catlyn\EcommerceBundle\Model\DefaultMockup;

/**
 * Configuration for the optimized mysql product index implementation.
 */
class OptimizedMysql extends DefaultMysql implements MockupConfigInterface
{
    /**
     * creates object mockup for given data
     *
     *
     */
    public function createMockupObject(int $objectId, array $data, array $relations): DefaultMockup
    {
        return new DefaultMockup($objectId, $data, $relations);
    }

    /**
     * Gets object mockup by id, can consider subIds and therefore return e.g. an array of values
     * always returns a object mockup if available
     *
     *
     */
    public function getObjectMockupById(int $objectId): DefaultMockup
    {
        /** @var AbstractMockupCacheWorker $worker */
        $worker = $this->getTenantWorker();

        return $worker->getMockupFromCache($objectId);
    }

    public function setTenantWorker(WorkerInterface $tenantWorker): void
    {
        if (!$tenantWorker instanceof OptimizedMysqlWorker) {
            throw new \InvalidArgumentException(sprintf(
                'Worker must be an instance of %s',
                OptimizedMysqlWorker::class
            ));
        }

        $this->checkTenantWorker($tenantWorker);
        $this->tenantWorker = $tenantWorker;
    }
}
