<?php

declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\AvailabilitySystem;

use Catlyn\EcommerceBundle\DependencyInjection\ServiceLocator\NameServiceLocator;
use Catlyn\EcommerceBundle\Exception\UnsupportedException;

class AvailabilitySystemLocator extends NameServiceLocator implements AvailabilitySystemLocatorInterface
{
    public function getAvailabilitySystem(?string $name = null): AvailabilitySystemInterface
    {
        return $this->locate($name);
    }

    public function hasAvailabilitySystem(string $name): bool
    {
        return $this->locator->has($name);
    }

    protected function buildNotFoundException(string $name): UnsupportedException
    {
        return new UnsupportedException(sprintf(
            'Availability system "%s" is not supported. Please check the configuration.',
            $name
        ));
    }
}
