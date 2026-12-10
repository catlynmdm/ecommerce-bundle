<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\OrderManager;

/**
 * Class AbstractListItem
 * template method pattern
 */
abstract class AbstractOrderListItem
{
    protected array $resultRow;

    public function __construct(array $resultRow)
    {
        $this->resultRow = $resultRow;
    }

    abstract public function getId(): int;
}
