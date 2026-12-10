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

use Catlyn\EcommerceBundle\IndexService\SynonymProvider\SynonymProviderInterface;
use Catlyn\EcommerceBundle\IndexService\Worker\WorkerInterface;

/**
 * Interface for IndexService Tenant Configurations using elastic search as index
 */
interface SearchConfigInterface extends ConfigInterface
{
    /**
     * returns condition for current subtenant
     *
     */
    public function getSubTenantCondition(): array;

    /**
     * creates and returns tenant worker suitable for this tenant configuration
     *
     */
    public function getTenantWorker(): WorkerInterface;

    /**
     * Get an associative array of configured synonym providers.
     *  - key: the name of the synonym provider configuration, which is equivalent to the name of the configured filter
     *  - value: the synonym provider
     *
     * @return SynonymProviderInterface[]
     */
    public function getSynonymProviders(): array;

    public function getClientConfig(?string $property = null): array|string|null;

    /**
     * returns the full field name
     *
     * @param bool $considerSubFieldNames - activate to consider subfield names like name.analyzed or score definitions like name^3
     *
     */
    public function getFieldNameMapped(string $fieldName, bool $considerSubFieldNames = false): string;

    /**
     * returns short field name based on full field name
     * also considers subfield names like name.analyzed etc.
     *
     *
     * @return false|int|string
     */
    public function getReverseMappedFieldName(string $fullFieldName): bool|int|string;
}
