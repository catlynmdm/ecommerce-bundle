<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\Maintenance;

use Catlyn\EcommerceBundle\CartManager\Cart;
use Catlyn\EcommerceBundle\Factory;
use Catlyn\Maintenance\TaskInterface;

/**
 * @internal
 */
class CleanupPendingOrdersTask implements TaskInterface
{
    public function execute(): void
    {
        $checkoutManager = Factory::getInstance()->getCheckoutManager(new Cart());
        $checkoutManager->cleanUpPendingOrders();
    }
}
