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

class ResponseWithAbortedPaymentStateException extends UnsupportedException
{
    protected ?string $paymentState;

    public function __construct(?string $newPaymentState)
    {
        $message = 'Got response although payment state was already aborted, new payment state was ' . $newPaymentState;
        parent::__construct($message);
        $this->paymentState = $newPaymentState;
    }

    public function getPaymentState(): ?string
    {
        return $this->paymentState;
    }
}
