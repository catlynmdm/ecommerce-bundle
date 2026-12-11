<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\Command\IndexService;

use Catlyn\Console\AbstractCommand;
use Catlyn\EcommerceBundle\Tools\SafeUnserializer;

abstract class AbstractIndexServiceCommand extends AbstractCommand
{
    const LOGGER_NAME = 'indexupdater';

    /**
     * Decodes a queue row passed between the parallel processes: JSON, or a serialized array from
     * an older version (restored without objects).
     *
     * @return array{id: int|string, tenants: string[]}
     */
    protected static function decodeRow(string $item): array
    {
        $row = str_starts_with($item, 'a:')
            ? SafeUnserializer::unserializeScalars($item)
            : json_decode($item, true, 16, JSON_THROW_ON_ERROR);

        if (!is_array($row) || !isset($row['id']) || !is_array($row['tenants'] ?? null)) {
            throw new \UnexpectedValueException('Invalid index queue item.');
        }

        return $row;
    }
}
