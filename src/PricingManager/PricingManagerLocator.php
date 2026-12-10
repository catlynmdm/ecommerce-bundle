<?php

declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\PricingManager;

use Catlyn\EcommerceBundle\DependencyInjection\ServiceLocator\CheckoutTenantAwareServiceLocator;
use Catlyn\EcommerceBundle\Exception\UnsupportedException;

class PricingManagerLocator extends CheckoutTenantAwareServiceLocator implements PricingManagerLocatorInterface
{
    public function getPricingManager(?string $tenant = null): PricingManagerInterface
    {
        return $this->locate($tenant);
    }

    public function hasPricingManager(string $tenant): bool
    {
        return $this->locator->has($tenant);
    }

    protected function buildNotFoundException(string $tenant): UnsupportedException
    {
        return new UnsupportedException(sprintf(
            'Pricing manager for tenant "%s" is not defined. Please check the configuration.',
            $tenant
        ));
    }
}
