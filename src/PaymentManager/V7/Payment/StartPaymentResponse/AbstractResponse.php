<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\PaymentManager\V7\Payment\StartPaymentResponse;

use Catlyn\EcommerceBundle\Model\AbstractOrder;

abstract class AbstractResponse implements StartPaymentResponseInterface
{
    protected AbstractOrder $order;

    /**
     * AbstractResponse constructor.
     *
     */
    public function __construct(AbstractOrder $order)
    {
        $this->order = $order;
    }

    public function getOrder(): AbstractOrder
    {
        return $this->order;
    }
}
