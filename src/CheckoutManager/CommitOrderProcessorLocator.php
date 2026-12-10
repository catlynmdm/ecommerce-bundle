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

class CommitOrderProcessorLocator extends CheckoutTenantAwareServiceLocator implements CommitOrderProcessorLocatorInterface
{
    public function getCommitOrderProcessor(?string $tenant = null): CommitOrderProcessorInterface
    {
        return $this->locate($tenant);
    }

    public function hasCommitOrderProcessor(string $tenant): bool
    {
        return $this->locator->has($tenant);
    }

    protected function buildNotFoundException(string $tenant): UnsupportedException
    {
        return new UnsupportedException(sprintf(
            'Commit order processor for checkout manager tenant "%s" is not defined. Please check the configuration.',
            $tenant
        ));
    }
}
