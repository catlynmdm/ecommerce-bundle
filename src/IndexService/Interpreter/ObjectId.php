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

class ObjectId implements InterpreterInterface
{
    public function interpret(mixed $value, ?array $config = null): ?int
    {
        if (!empty($value) && $value instanceof AbstractObject) {
            return $value->getId();
        }

        return null;
    }
}
