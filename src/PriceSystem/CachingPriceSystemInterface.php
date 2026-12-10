<?php

declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\PriceSystem;

interface CachingPriceSystemInterface extends PriceSystemInterface
{
    /**
     * Loads price infos once for given product entries and caches them
     *
     *
     */
    public function loadPriceInfos(array $productEntries, array $options): mixed;

    /**
     * Clears cached price infos
     *
     *
     */
    public function clearPriceInfos(array $productEntries, array $options): mixed;
}
