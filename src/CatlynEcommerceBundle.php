<?php
declare(strict_types=1);

/**
 * Pimcore
 *
 * This source file is available under two different licenses:
 * - GNU General Public License version 3 (GPLv3)
 * - Pimcore Commercial License (PCL)
 * Full copyright and license information is available in
 * LICENSE.md which is distributed with this source code.
 *
 *  @copyright  Copyright (c) Pimcore GmbH (http://www.pimcore.org)
 *  @license    http://www.pimcore.org/license     GPLv3 and PCL
 */

namespace Catlyn\EcommerceBundle;

use Catlyn\Bundle\ApplicationLoggerBundle\CatlynApplicationLoggerBundle;
use Catlyn\EcommerceBundle\DependencyInjection\Compiler\RegisterConfiguredServicesPass;
use Catlyn\EcommerceBundle\Tools\Installer;
use Catlyn\EcommerceBundle\Type\Decimal;
use Catlyn\Bundle\GoogleMarketingBundle\CatlynGoogleMarketingBundle;
use Catlyn\Bundle\PersonalizationBundle\CatlynPersonalizationBundle;
use Catlyn\Extension\Bundle\AbstractCatlynBundle;
use Catlyn\Extension\Bundle\CatlynBundleAdminClassicInterface;
use Catlyn\Extension\Bundle\Traits\BundleAdminClassicTrait;
use Catlyn\HttpKernel\Bundle\DependentBundleInterface;
use Catlyn\HttpKernel\BundleCollection\BundleCollection;
use Catlyn\Version;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\WebpackEncoreBundle\WebpackEncoreBundle;

class CatlynEcommerceBundle extends AbstractCatlynBundle implements DependentBundleInterface, CatlynBundleAdminClassicInterface
{
    use BundleAdminClassicTrait;

    public function getVersion(): string
    {
        return sprintf('%s build %s', Version::getVersion(), Version::getRevision());
    }

    public function build(ContainerBuilder $container): void
    {
        $container->addCompilerPass(new RegisterConfiguredServicesPass());
    }

    public function getCssPaths(): array
    {
        return [
            '/bundles/catlynecommerce/css/backend.css',
            '/bundles/catlynecommerce/css/pricing.css',
        ];
    }

    public function getJsPaths(): array
    {
        return [
            '/bundles/catlynecommerce/js/indexfieldselectionfield/data/indexFieldSelectionField.js',
            '/bundles/catlynecommerce/js/indexfieldselectionfield/tags/indexFieldSelectionField.js',
            '/bundles/catlynecommerce/js/indexfieldselectionfield/data/indexFieldSelectionCombo.js',
            '/bundles/catlynecommerce/js/indexfieldselectionfield/tags/indexFieldSelectionCombo.js',
            '/bundles/catlynecommerce/js/indexfieldselectionfield/data/indexFieldSelection.js',
            '/bundles/catlynecommerce/js/indexfieldselectionfield/tags/indexFieldSelection.js',
            '/bundles/catlynecommerce/js/startup.js',
            '/bundles/catlynecommerce/js/pricing/config/panel.js',
            '/bundles/catlynecommerce/js/pricing/config/item.js',
            '/bundles/catlynecommerce/js/pricing/config/objects.js',
            '/bundles/catlynecommerce/js/pricing/conditions/targetGroup.js',
            '/bundles/catlynecommerce/js/voucherservice/VoucherSeriesTab.js',
            '/bundles/catlynecommerce/js/order/OrderTab.js',
            '/admin/ecommerceframework/config/js-config',
        ];
    }

    public function boot(): void
    {
        $container = $this->container;
        // set default decimal scale from config
        Decimal::setDefaultScale($container->getParameter('catlyn_ecommerce.decimal_scale'));
    }

    public function getInstaller(): Installer
    {
        return $this->container->get(Installer::class);
    }

    public static function registerDependentBundles(BundleCollection $collection): void
    {
        $collection->addBundle(CatlynApplicationLoggerBundle::class);
        $collection->addBundle(CatlynPersonalizationBundle::class);
        $collection->addBundle(CatlynGoogleMarketingBundle::class);
        $collection->addBundle(new WebpackEncoreBundle());
    }
}
