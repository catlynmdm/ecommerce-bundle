<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\CartManager\Cart;

use Catlyn\EcommerceBundle\Factory;

/**
 * @method \Catlyn\EcommerceBundle\CartManager\Cart[] load()
 * @method \Catlyn\EcommerceBundle\CartManager\Cart|false current()
 * @method int getTotalCount()
 * @method \Catlyn\EcommerceBundle\CartManager\Cart\Listing\Dao getDao()
 * @method void setCartClass(string $cartClass)
 */
class Listing extends \Catlyn\Model\Listing\AbstractListing
{
    public function __construct()
    {
        $this->getDao()->setCartClass(Factory::getInstance()->getCartManager()->getCartClassName());
    }

    /**
     * @param string $key The key to check
     *
     */
    public function isValidOrderKey(string $key): bool
    {
        return in_array($key, ['userId', 'name', 'creationDateTimestamp', 'modificationDateTimestamp']);
    }

    public function getCarts(): array
    {
        return $this->getData();
    }

    public function setCarts(array $carts): static
    {
        return $this->setData($carts);
    }
}
