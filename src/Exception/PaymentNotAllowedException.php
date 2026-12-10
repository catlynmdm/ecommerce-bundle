<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\Exception;

use Catlyn\EcommerceBundle\CartManager\CartInterface;
use Catlyn\EcommerceBundle\Model\AbstractOrder;

class PaymentNotAllowedException extends AbstractEcommerceException
{
    protected AbstractOrder $order;

    protected ?CartInterface $cart = null;

    protected ?bool $orderNeedsUpdate = null;

    /**
     * PaymentNotAllowedException constructor.
     *
     */
    public function __construct(string $message, AbstractOrder $order, ?CartInterface $cart = null, ?bool $orderNeedsUpdate = null)
    {
        parent::__construct($message);

        $this->order = $order;
        $this->cart = $cart;
        $this->orderNeedsUpdate = $orderNeedsUpdate;
    }
}
