<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\OrderManager\Order\Listing\Filter\Search;

use Catlyn\EcommerceBundle\OrderManager\Order\Listing\Filter\AbstractSearch;

class Customer extends AbstractSearch
{
    protected function getConditionColumn(): string
    {
        return 'CONCAT(order.invoiceFirstName, " ", order.invoiceLastName)';
    }
}
