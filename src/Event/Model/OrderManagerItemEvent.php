<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\Event\Model;

use Catlyn\EcommerceBundle\CartManager\CartItemInterface;
use Catlyn\EcommerceBundle\Model\AbstractOrderItem;
use Catlyn\Event\Traits\ArgumentsAwareTrait;
use Symfony\Contracts\EventDispatcher\Event;

class OrderManagerItemEvent extends Event
{
    use ArgumentsAwareTrait;

    protected CartItemInterface $cartItem;

    /**+
     * @var bool
     */
    protected bool $isGiftItem;

    protected ?AbstractOrderItem $orderItem = null;

    /**
     * OrderManagerItemEvent constructor.
     *
     */
    public function __construct(CartItemInterface $cartItem, bool $isGiftItem, ?AbstractOrderItem $orderItem, array $arguments = [])
    {
        $this->cartItem = $cartItem;
        $this->isGiftItem = $isGiftItem;
        $this->orderItem = $orderItem;
        $this->arguments = $arguments;
    }

    public function getCartItem(): CartItemInterface
    {
        return $this->cartItem;
    }

    public function setCartItem(CartItemInterface $cartItem): void
    {
        $this->cartItem = $cartItem;
    }

    public function isGiftItem(): bool
    {
        return $this->isGiftItem;
    }

    public function setIsGiftItem(bool $isGiftItem): void
    {
        $this->isGiftItem = $isGiftItem;
    }

    public function getOrderItem(): ?AbstractOrderItem
    {
        return $this->orderItem;
    }

    public function setOrderItem(AbstractOrderItem $orderItem): void
    {
        $this->orderItem = $orderItem;
    }
}
