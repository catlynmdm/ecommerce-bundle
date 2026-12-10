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

use Catlyn\EcommerceBundle\Model\AbstractOrder as Order;
use Catlyn\EcommerceBundle\Model\AbstractOrderItem as OrderItem;

interface OrderListItemInterface
{
    public function getId(): int;

    public function reference(): OrderItem|Order|null;
}
