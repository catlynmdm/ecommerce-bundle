<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\DependencyInjection;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;

/**
 * Reads configuration still written under the upstream key "pimcore_ecommerce_framework" as
 * "catlyn_ecommerce", and keeps the "@PimcoreEcommerceFramework" Twig namespace working.
 *
 * @internal
 */
final class LegacyConfigExtension extends Extension implements PrependExtensionInterface
{
    public const ALIAS = 'pimcore_ecommerce_framework';

    public function getAlias(): string
    {
        return self::ALIAS;
    }

    public function prepend(ContainerBuilder $container): void
    {
        $configs = $container->getExtensionConfig(self::ALIAS);
        if ($configs) {
            trigger_deprecation('catlyn/ecommerce-bundle', '1.0', 'The "%s" configuration key is deprecated, use "catlyn_ecommerce".', self::ALIAS);
        }
        foreach (array_reverse($configs) as $config) {
            $container->prependExtensionConfig('catlyn_ecommerce', $config);
        }

        $container->prependExtensionConfig('twig', [
            'paths' => [\dirname(__DIR__) . '/Resources/views' => 'PimcoreEcommerceFramework'],
        ]);
    }

    public function load(array $configs, ContainerBuilder $container): void
    {
    }
}
