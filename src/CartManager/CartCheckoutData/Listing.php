<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\CartManager\CartCheckoutData;

use Catlyn\EcommerceBundle\CartManager\CartCheckoutData;

/**
 * @method CartCheckoutData[] load()
 * @method CartCheckoutData|false current()
 * @method int getTotalCount()
 * @method \Catlyn\EcommerceBundle\CartManager\CartCheckoutData\Listing\Dao getDao()
 */
class Listing extends \Catlyn\Model\Listing\AbstractListing
{
    public function isValidOrderKey(string $key): bool
    {
        if ($key == 'key' || $key == 'cartId') {
            return true;
        }

        return false;
    }

    public function getCartCheckoutDataItems(): array
    {
        return $this->getData();
    }

    public function setCartCheckoutDataItems(array $cartCheckoutDataItems): Listing
    {
        return $this->setData($cartCheckoutDataItems);
    }
}
