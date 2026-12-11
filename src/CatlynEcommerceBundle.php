<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle;

use Catlyn\Bundle\ApplicationLoggerBundle\CatlynApplicationLoggerBundle;
use Catlyn\EcommerceBundle\DependencyInjection\Compiler\RegisterConfiguredServicesPass;
use Catlyn\EcommerceBundle\DependencyInjection\LegacyConfigExtension;
use Catlyn\EcommerceBundle\Tools\Installer;
use Catlyn\EcommerceBundle\Tools\SafeUnserializer;
use Catlyn\EcommerceBundle\Type\Decimal;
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
        $container->registerExtension(new LegacyConfigExtension());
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

        // classes that may be restored from serialized carts, pricing rules and mockups
        SafeUnserializer::configure(
            $container->getParameter('catlyn_ecommerce.unserialize_allowed_classes'),
            array_merge(
                array_values($container->getParameter('catlyn_ecommerce.pricing_manager.condition_mapping')),
                array_values($container->getParameter('catlyn_ecommerce.pricing_manager.action_mapping'))
            ),
            $container->getParameter('catlyn_ecommerce.cart_manager.cart_classes')
        );
    }

    public function getInstaller(): Installer
    {
        return $this->container->get(Installer::class);
    }

    public static function registerDependentBundles(BundleCollection $collection): void
    {
        $collection->addBundle(CatlynApplicationLoggerBundle::class);
        $collection->addBundle(new WebpackEncoreBundle());
    }
}
