<?php

declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\PaymentManager;

use Catlyn\EcommerceBundle\PaymentManager\Exception\ProviderNotFoundException;
use Catlyn\EcommerceBundle\PaymentManager\V7\Payment\PaymentInterface;

interface PaymentManagerInterface
{
    /**
     * Get a payment provider by name
     *
     *
     *
     * @throws ProviderNotFoundException
     */
    public function getProvider(string $name): PaymentInterface;

    /**
     * Get configured payment providers
     *
     */
    public function getProviderTypes(): array;
}
