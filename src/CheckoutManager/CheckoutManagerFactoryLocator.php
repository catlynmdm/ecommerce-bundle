<?php

declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\CheckoutManager;

use Catlyn\EcommerceBundle\DependencyInjection\ServiceLocator\CheckoutTenantAwareServiceLocator;
use Catlyn\EcommerceBundle\Exception\UnsupportedException;

class CheckoutManagerFactoryLocator extends CheckoutTenantAwareServiceLocator implements CheckoutManagerFactoryLocatorInterface
{
    public function getCheckoutManagerFactory(?string $tenant = null): CheckoutManagerFactoryInterface
    {
        return $this->locate($tenant);
    }

    public function hasCheckoutManagerFactory(string $tenant): bool
    {
        return $this->locator->has($tenant);
    }

    protected function buildNotFoundException(string $tenant): UnsupportedException
    {
        return new UnsupportedException(sprintf(
            'There is no factory defined for checkout manager tenant "%s". Please check the configuration.',
            $tenant
        ));
    }
}
