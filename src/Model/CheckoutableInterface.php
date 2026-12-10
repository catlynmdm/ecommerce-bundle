<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\Model;

use Catlyn\EcommerceBundle\AvailabilitySystem\AvailabilityInterface;
use Catlyn\EcommerceBundle\AvailabilitySystem\AvailabilitySystemInterface;
use Catlyn\EcommerceBundle\PriceSystem\PriceInfoInterface;
use Catlyn\EcommerceBundle\PriceSystem\PriceInterface;
use Catlyn\EcommerceBundle\PriceSystem\PriceSystemInterface;

/**
 * Interface CheckoutableInterface
 */
interface CheckoutableInterface extends ProductInterface
{
    /**
     * defines the name of the price system for this product.
     * there should either be a attribute in pro product object or
     * it should be overwritten in mapped sub classes of product classes
     */
    public function getPriceSystemName(): string;

    /**
     * defines the name of the availability system for this product.
     * there should either be a attribute in pro product object or
     * it should be overwritten in mapped sub classes of product classes
     */
    public function getAvailabilitySystemName(): string;

    /**
     * checks if product is bookable
     */
    public function getOSIsBookable(int $quantityScale = 1): bool;

    /**
     * returns instance of price system implementation based on result of getPriceSystemName()
     */
    public function getPriceSystemImplementation(): PriceSystemInterface;

    /**
     * returns instance of availability system implementation based on result of getAvailabilitySystemName()
     */
    public function getAvailabilitySystemImplementation(): AvailabilitySystemInterface;

    /**
     * returns price for given quantity scale
     */
    public function getOSPrice(int $quantityScale = 1): PriceInterface;

    /**
     * returns price info for given quantity scale.
     * price info might contain price and additional information for prices like discounts, ...
     */
    public function getOSPriceInfo(int $quantityScale = 1): PriceInfoInterface;

    /**
     * returns availability info based on given quantity
     */
    public function getOSAvailabilityInfo(?int $quantity = null): AvailabilityInterface;
}
