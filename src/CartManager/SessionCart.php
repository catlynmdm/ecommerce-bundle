<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\CartManager;

use Catlyn\EcommerceBundle\EventListener\SessionBagListener;
use Catlyn\EcommerceBundle\Exception\UnserializeException;
use Catlyn\EcommerceBundle\Tools\SafeUnserializer;
use Catlyn\Logger;
use Symfony\Component\HttpFoundation\Exception\SessionNotFoundException;
use Symfony\Component\HttpFoundation\Session\Attribute\AttributeBagInterface;

class SessionCart extends AbstractCart implements CartInterface
{
    /**
     * @var SessionCart[]|null
     */
    protected static ?array $unserializedCarts = null;

    protected function getCartItemClassName(): string
    {
        return SessionCartItem::class;
    }

    protected function getCartCheckoutDataClassName(): string
    {
        return SessionCartCheckoutData::class;
    }

    protected static function getSessionBag(): AttributeBagInterface
    {
        try {
            $session = \Catlyn::getContainer()->get('request_stack')->getSession();
        } catch (SessionNotFoundException $e) {
            trigger_deprecation('catlyn/catlyn', '10.5',
                sprintf('Session used with non existing request stack in %s, that will not be possible in Catlyn 11.', __CLASS__));

            $session = \Catlyn::getContainer()->get('session');
        }

        /** @var AttributeBagInterface $sessionBag */
        $sessionBag = $session->getBag(SessionBagListener::ATTRIBUTE_BAG_CART);

        if (empty($sessionBag->get('carts'))) {
            $sessionBag->set('carts', []);
        }

        return $sessionBag;
    }

    public function save(): void
    {
        $session = static::getSessionBag();

        if (!$this->getId()) {
            $this->setId(uniqid('sesscart_'));
        }

        $carts = $session->get('carts');
        $carts[$this->getId()] = serialize($this);

        $session->set('carts', $carts);
    }

    /**
     *
     * @throws \Exception if the cart is not yet saved.
     */
    public function delete(): void
    {
        $session = static::getSessionBag();

        if (!$this->getId()) {
            throw new \Exception('Cart saved not yet.');
        }

        $this->clear();

        $carts = $session->get('carts');
        unset($carts[$this->getId()]);

        $session->set('carts', $carts);
    }

    public function sortItems(callable $value_compare_func): static
    {
        if (is_array($this->items)) {
            uasort($this->items, $value_compare_func);
        }

        return $this;
    }

    public static function getById(int|string $id): ?SessionCart
    {
        $carts = static::getAllCartsForUser(-1);

        return $carts[$id] ?? null;
    }

    /**
     * @static
     *
     * @return SessionCart[]
     */
    public static function getAllCartsForUser(int $userId): array
    {
        if (null === static::$unserializedCarts) {
            static::$unserializedCarts = [];

            $sessionBag = static::getSessionBag();
            $carts = $sessionBag->get('carts');
            $dropped = false;

            foreach ($carts as $key => $serializedCart) {
                $cart = null;

                try {
                    $cart = is_string($serializedCart) ? SafeUnserializer::unserializeCart($serializedCart) : null;
                } catch (UnserializeException $e) {
                    Logger::warning('Session cart dropped: ' . $e->getMessage());
                }

                if (!$cart instanceof self || $cart->getId() === null) {
                    // not a cart this code wrote: drop it instead of failing on every request
                    unset($carts[$key]);
                    $dropped = true;

                    continue;
                }

                static::$unserializedCarts[$cart->getId()] = $cart;
            }

            if ($dropped) {
                $sessionBag->set('carts', $carts);
            }
        }

        return static::$unserializedCarts;
    }

    /**
     *
     * @internal
     */
    public function __sleep(): array
    {
        $vars = parent::__sleep();

        $blockedVars = ['creationDate', 'modificationDate', 'priceCalculator'];

        $finalVars = [];
        foreach ($vars as $key) {
            if (!in_array($key, $blockedVars)) {
                $finalVars[] = $key;
            }
        }

        return $finalVars;
    }

    /**
     * modified flag needs to be set
     *
     * @internal
     */
    public function __wakeup(): void
    {
        $timestampBackup = $this->getModificationDate();

        // set current cart
        foreach ($this->getItems() as $item) {
            $item->setCart($this);

            if ($item->getSubItems()) {
                foreach ($item->getSubItems() as $subItem) {
                    $subItem->setCart($this);
                }
            }
        }
        $this->modified();

        $this->setModificationDate($timestampBackup);
    }
}
