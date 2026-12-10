<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\IndexService\Interpreter;

use Catlyn\Model\DataObject\AbstractObject;

class DefaultObjects implements RelationInterpreterInterface
{
    public function interpret(mixed $value, ?array $config = null): array
    {
        $result = [];

        if (is_array($value)) {
            foreach ($value as $v) {
                $result[] = ['dest' => $v->getId(), 'type' => 'object'];
            }
        } elseif ($value instanceof AbstractObject) {
            $result[] = ['dest' => $value->getId(), 'type' => 'object'];
        }

        return $result;
    }
}
