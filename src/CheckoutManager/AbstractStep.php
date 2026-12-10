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

abstract class AbstractStep implements CheckoutStepInterface
{
    protected CartInterface $cart;

    protected array $options = [];

    /**
     * AbstractStep constructor.
     *
     */
    public function __construct(CartInterface $cart, array $options = [])
    {
        $this->cart = $cart;
        $this->options = $options;
    }
}
