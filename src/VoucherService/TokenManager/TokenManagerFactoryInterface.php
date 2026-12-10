<?php

declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\VoucherService\TokenManager;

use Catlyn\EcommerceBundle\Model\AbstractVoucherTokenType;

interface TokenManagerFactoryInterface
{
    public function getTokenManager(AbstractVoucherTokenType $configuration): TokenManagerInterface;
}
