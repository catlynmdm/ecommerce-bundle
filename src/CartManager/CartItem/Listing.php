<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\CartManager\CartItem;

use Catlyn\EcommerceBundle\CartManager\CartItemInterface;

/**
 * @method CartItemInterface[] load()
 * @method CartItemInterface|false current()
 * @method int getTotalCount()
 * @method int getTotalAmount()
 * @method \Catlyn\EcommerceBundle\CartManager\CartItem\Listing\Dao getDao()
 */
class Listing extends \Catlyn\Model\Listing\AbstractListing
{
    protected array $order = ['ASC'];

    protected array $orderKey = ['`sortIndex`', '`addedDateTimestamp`'];

    public function isValidOrderKey(string $key): bool
    {
        if (in_array($key, ['productId', 'cartId', 'count', 'itemKey', 'addedDateTimestamp', 'sortIndex'])) {
            return true;
        }

        return false;
    }

    /**
     * @return CartItemInterface[]
     */
    public function getCartItems(): array
    {
        return $this->getData();
    }

    /**
     * @param CartItemInterface[] $cartItems
     *
     * @return $this
     */
    public function setCartItems(array $cartItems): static
    {
        return $this->setData($cartItems);
    }

    public function setCartItemClassName(string $className): void
    {
        $this->getDao()->setClassName($className);
    }
}
