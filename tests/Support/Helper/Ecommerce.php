<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\Tests\Support\Helper;

use Codeception\Lib\ModuleContainer;
use Codeception\Module;
use Catlyn\EcommerceBundle\PricingManager\Condition\VoucherToken;
use Catlyn\EcommerceBundle\Tools\Installer;
use Catlyn\Model\DataObject\FilterDefinition;
use Catlyn\Model\DataObject\OfferToolCustomProduct;
use Catlyn\Model\DataObject\OfferToolOffer;
use Catlyn\Model\DataObject\OfferToolOfferItem;
use Catlyn\Model\DataObject\OnlineShopOrder;
use Catlyn\Model\DataObject\OnlineShopOrderItem;
use Catlyn\Model\DataObject\OnlineShopTaxClass;
use Catlyn\Model\DataObject\OnlineShopVoucherSeries;
use Catlyn\Tests\Support\Helper\Catlyn;
use Catlyn\Tests\Support\Util\Autoloader;

class Ecommerce extends Module
{
    public function __construct(ModuleContainer $moduleContainer, ?array $config = null)
    {
        $this->config = array_merge($this->config, [
            'run_installer' => true,
        ]);

        parent::__construct($moduleContainer, $config);
    }

    public function _beforeSuite(array $settings = []): void
    {
        if ($this->config['run_installer']) {
            /** @var Catlyn $catlynModule */
            $catlynModule = $this->getModule('\\' . Catlyn::class);

            $this->debug('[ECOMMERCE] Running ecommerce framework installer');

            // install ecommerce framework
            $installer = $catlynModule->getContainer()->get(Installer::class);
            $installer->install();

            //explicitly load installed classes so that the new ones are used during tests
            Autoloader::load(OnlineShopTaxClass::class);
            Autoloader::load(FilterDefinition::class);
            Autoloader::load(OfferToolCustomProduct::class);
            Autoloader::load(OfferToolOfferItem::class);
            Autoloader::load(OfferToolOffer::class);
            Autoloader::load(OnlineShopOrderItem::class);
            Autoloader::load(OnlineShopOrder::class);
            Autoloader::load(OnlineShopVoucherSeries::class);
            Autoloader::load(VoucherToken::class);
        }
    }
}
