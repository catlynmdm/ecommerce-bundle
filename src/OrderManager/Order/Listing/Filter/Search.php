<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\OrderManager\Order\Listing\Filter;

/**
 * Search filter with flexible column definition
 */
class Search extends AbstractSearch
{
    /**
     * Search column
     *
     */
    protected string $column;

    public function __construct(string $value, string $column)
    {
        parent::__construct($value);
        $this->column = $column;
    }

    protected function getConditionColumn(): string
    {
        return $this->column;
    }
}
