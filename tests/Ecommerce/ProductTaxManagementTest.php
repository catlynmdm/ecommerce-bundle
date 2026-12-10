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

namespace Catlyn\EcommerceBundle\Tests\Ecommerce;

use Codeception\Stub;
use Catlyn\EcommerceBundle\Model\AbstractProduct;
use Catlyn\EcommerceBundle\Model\CheckoutableInterface;
use Catlyn\EcommerceBundle\Model\Currency;
use Catlyn\EcommerceBundle\PriceSystem\AttributePriceSystem;
use Catlyn\EcommerceBundle\PriceSystem\Price;
use Catlyn\EcommerceBundle\PriceSystem\TaxManagement\TaxEntry;
use Catlyn\EcommerceBundle\PricingManager\PricingManager;
use Catlyn\EcommerceBundle\PricingManager\PricingManagerLocator;
use Catlyn\EcommerceBundle\Tests\Support\Test\EcommerceTestCase;
use Catlyn\EcommerceBundle\Type\Decimal;
use Catlyn\Model\DataObject\OnlineShopTaxClass;

class ProductTaxManagementTest extends EcommerceTestCase
{
    private function setUpProduct(float $grossPrice, array $taxes = [], string $combinationType = TaxEntry::CALCULATION_MODE_COMBINE): CheckoutableInterface
    {
        $grossPrice = Decimal::create($grossPrice);

        $taxClass = new OnlineShopTaxClass();
        $taxEntries = new \Catlyn\Model\DataObject\Fieldcollection();

        foreach ($taxes as $name => $tax) {
            $entry = new \Catlyn\Model\DataObject\Fieldcollection\Data\TaxEntry();
            $entry->setPercent($tax);
            $entry->setName($name);
            $taxEntries->add($entry);
        }
        $taxClass->setTaxEntries($taxEntries);
        $taxClass->setTaxEntryCombinationType($combinationType);

        $environment = $this->buildEnvironment();

        $pricingManagers = Stub::make(PricingManagerLocator::class, [
            'getPricingManager' => function () {
                return new PricingManager([], []);
            },
        ]);

        $priceSystem = Stub::construct(AttributePriceSystem::class, [$pricingManagers, $environment], [
            'getTaxClassForProduct' => function () use ($taxClass) {
                return $taxClass;
            },
            'getPriceClassInstance' => function (Decimal $amount) {
                return new Price($amount, new Currency('EUR'));
            },
            'calculateAmount' => function () use ($grossPrice): Decimal {
                return $grossPrice;
            },
        ]);

        /** @var AbstractProduct|\PHPUnit_Framework_MockObject_Stub $product */
        $product = Stub::construct(AbstractProduct::class, [], [
            'getId' => function () {
                return 5;
            },
            'getPriceSystemImplementation' => function () use ($priceSystem) {
                return $priceSystem;
            },
            'getCategories' => function () {
                return [];
            },
        ]);

        return $product;
    }

    public function testPriceWithoutTaxEntries(): void
    {
        $product = $this->setUpProduct(100);
        $price = $product->getOSPrice();

        $this->assertSame('100.0000', $price->getAmount()->asString(), 'Get Price Amount without any tax entries');
        $this->assertSame('100.0000', $price->getNetAmount()->asString(), 'Get net amount without any tax entries');
        $this->assertSame('100.0000', $price->getGrossAmount()->asString(), 'Get gross amount without any tax entries');
    }

    public function testPriceWithTaxEntriesCombine(): void
    {
        $product = $this->setUpProduct(100, ['tax_1' => 10, 'tax_2' => 15]);
        $price = $product->getOSPrice();

        $this->assertSame('100.0000', $price->getGrossAmount()->asString(), 'Get gross amount with tax 10% + 15% combine');
        $this->assertSame('80.0000', $price->getNetAmount()->asString(), 'Get net amount 10% + 15% combine');
    }

    public function testPriceWithTaxEntriesOneAfterAnother(): void
    {
        $product = $this->setUpProduct(100, ['tax_1' => 10, 'tax_2' => 15], TaxEntry::CALCULATION_MODE_ONE_AFTER_ANOTHER);
        $price = $product->getOSPrice();

        $this->assertSame('100.0000', $price->getGrossAmount()->asString(), 'Get gross amount with tax 10% + 15% one-after-another');
        $this->assertSame('79.0514', $price->getNetAmount()->asString(), 'Get net amount 10% + 15% one-after-another');
    }
}
