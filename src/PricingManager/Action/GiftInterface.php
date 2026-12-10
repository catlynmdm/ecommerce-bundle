<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\PricingManager\Action;

use Catlyn\EcommerceBundle\Model\AbstractProduct;
use Catlyn\EcommerceBundle\PricingManager\ActionInterface;

/**
 * Adds a gift product to the given cart
 */
interface GiftInterface extends ActionInterface, CartActionInterface
{
    /**
     * Set gift product
     *
     *
     */
    public function setProduct(AbstractProduct $product): GiftInterface;

    public function getProduct(): ?AbstractProduct;
}
