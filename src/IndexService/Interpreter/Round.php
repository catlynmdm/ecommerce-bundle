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

class Round implements InterpreterInterface
{
    public function interpret(mixed $value, ?array $config = null): ?float
    {
        if (is_numeric($value)) {
            return round($value, 0);
        }

        return null;
    }
}
