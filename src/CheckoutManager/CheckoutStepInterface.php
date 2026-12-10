<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\CheckoutManager;

use Catlyn\EcommerceBundle\CartManager\CartInterface;

/**
 * Interface for checkout step implementations of online shop framework
 */
interface CheckoutStepInterface
{
    public function __construct(CartInterface $cart, array $options = []);

    /**
     * Returns checkout step name
     *
     */
    public function getName(): string;

    /**
     * Returns saved data of step
     *
     */
    public function getData(): mixed;

    /**
     * Sets delivered data and commits step
     *
     *
     */
    public function commit(mixed $data): bool;
}
