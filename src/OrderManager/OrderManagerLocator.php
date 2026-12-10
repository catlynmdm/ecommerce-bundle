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

use Catlyn\EcommerceBundle\DependencyInjection\ServiceLocator\CheckoutTenantAwareServiceLocator;
use Catlyn\EcommerceBundle\Exception\UnsupportedException;
use Catlyn\EcommerceBundle\OrderManager\V7\OrderManagerInterface;

class OrderManagerLocator extends CheckoutTenantAwareServiceLocator implements OrderManagerLocatorInterface
{
    public function getOrderManager(?string $tenant = null): OrderManagerInterface
    {
        return $this->locate($tenant);
    }

    public function hasOrderManager(string $tenant): bool
    {
        return $this->locator->has($tenant);
    }

    protected function buildNotFoundException(string $tenant): UnsupportedException
    {
        return new UnsupportedException(sprintf(
            'Order manager for tenant "%s" is not defined. Please check the configuration.',
            $tenant
        ));
    }
}
