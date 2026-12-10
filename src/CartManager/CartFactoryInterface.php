<?php

declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\CartManager;

use Catlyn\EcommerceBundle\EnvironmentInterface;

interface CartFactoryInterface
{
    public function getCartClassName(EnvironmentInterface $environment): string;

    public function create(EnvironmentInterface $environment, string $name, ?string $id = null, array $options = []): CartInterface;
}
