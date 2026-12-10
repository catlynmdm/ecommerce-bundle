<?php

declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\DependencyInjection\ServiceLocator;

abstract class AssortmentTenantAwareServiceLocator extends TenantAwareServiceLocator
{
    protected function getEnvironmentTenant(): ?string
    {
        return $this->environment->getCurrentAssortmentTenant();
    }
}
