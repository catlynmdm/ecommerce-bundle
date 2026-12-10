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
 * Interface for IndexService Tenant Configurations with mockup implementations
 */
interface MockupConfigInterface
{
    /**
     * creates object mockup for given data
     */
    public function createMockupObject(int $objectId, array $data, array $relations): mixed;
}
