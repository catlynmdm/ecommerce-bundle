<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

// Old Pimcore\Bundle\EcommerceFrameworkBundle\* names keep working: each one becomes an alias of
// its Catlyn\EcommerceBundle\* class the first time it is used. See README, "Coming from Pimcore".
spl_autoload_register(static function (string $class): void {
    $legacy = 'Pimcore\\Bundle\\EcommerceFrameworkBundle\\';
    if (!str_starts_with($class, $legacy)) {
        return;
    }

    $name = substr($class, strlen($legacy));
    $target = 'Catlyn\\EcommerceBundle\\' . ($name === 'PimcoreEcommerceFrameworkBundle' ? 'CatlynEcommerceBundle' : $name);
    if (class_exists($target) || interface_exists($target) || trait_exists($target) || enum_exists($target)) {
        class_alias($target, $class);
    }
});
