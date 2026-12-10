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

use Catlyn\EcommerceBundle\OrderManager\V7\OrderManagerInterface;

interface OrderManagerLocatorInterface
{
    public function getOrderManager(?string $tenant = null): OrderManagerInterface;

    public function hasOrderManager(string $tenant): bool;
}
