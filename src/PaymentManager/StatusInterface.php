<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\PaymentManager;

/**
 * Interface StatusInterface
 */
interface StatusInterface
{
    const STATUS_PENDING = 'paymentPending';

    const STATUS_AUTHORIZED = 'paymentAuthorized';

    const STATUS_CANCELLED = 'cancelled';

    const STATUS_CLEARED = 'committed';

    /**
     * payment reference from payment provider
     *
     */
    public function getPaymentReference(): string;

    /**
     * catlyn internal payment id, necessary to identify payment information in order object
     *
     */
    public function getInternalPaymentId(): string;

    /**
     * payment message provided from payment provider - e.g. error message on error
     *
     */
    public function getMessage(): string;

    /**
     * internal catlyn order status - see also constants \Catlyn\EcommerceBundle\Model\AbstractOrder::ORDER_STATE_*
     *
     */
    public function getStatus(): string;

    /**
     * additional payment data
     *
     */
    public function getData(): array;
}
