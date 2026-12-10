<?php
declare(strict_types=1);

/**
 * Pimcore
 *
 * This source file is available under two different licenses:
 * - GNU General Public License version 3 (GPLv3)
 * - Pimcore Commercial License (PCL)
 * Full copyright and license information is available in
 * LICENSE.md which is distributed with this source code.
 *
 *  @copyright  Copyright (c) Pimcore GmbH (http://www.pimcore.org)
 *  @license    http://www.pimcore.org/license     GPLv3 and PCL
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
