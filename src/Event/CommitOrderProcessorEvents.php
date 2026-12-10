<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\Event;

final class CommitOrderProcessorEvents
{
    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\CommitOrderProcessorEvent")
     *
     * @var string
     */
    const PRE_COMMIT_ORDER_PAYMENT = 'catlyn.ecommerce.commitorderprocessor.preCommitOrderPayment';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\CommitOrderProcessorEvent")
     *
     * @var string
     */
    const POST_COMMIT_ORDER_PAYMENT = 'catlyn.ecommerce.commitorderprocessor.postCommitOrderPayment';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\CommitOrderProcessorEvent")
     *
     * @var string
     */
    const PRE_COMMIT_ORDER = 'catlyn.ecommerce.commitorderprocessor.preCommitOrder';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\CommitOrderProcessorEvent")
     *
     * @var string
     */
    const POST_COMMIT_ORDER = 'catlyn.ecommerce.commitorderprocessor.postCommitOrder';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\CommitOrderProcessorEvent")
     *
     * @var string
     */
    const PRE_CLEANUP_PENDING_ORDER = 'catlyn.ecommerce.commitorderprocessor.preCleanupPendingOrder';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\CommitOrderProcessorEvent")
     *
     * @var string
     */
    const PRE_CLEANUP_PENDING_PAYMENT = 'catlyn.ecommerce.commitorderprocessor.preCleanupPendingPayment';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\SendConfirmationMailEvent")
     *
     * @var string
     */
    const SEND_CONFIRMATION_MAILS = 'catlyn.ecommerce.commitorderprocessor.sendConfirmationMails';
}
