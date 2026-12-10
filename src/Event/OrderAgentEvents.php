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

final class OrderAgentEvents
{
    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\OrderAgentEvent")
     *
     * @var string
     */
    const PRE_INIT_PAYMENT = 'catlyn.ecommerce.orderagent.preInitPayment';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\OrderAgentEvent")
     *
     * @var string
     */
    const POST_INIT_PAYMENT = 'catlyn.ecommerce.orderagent.postInitPayment';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\OrderAgentEvent")
     *
     * @var string
     */
    const PRE_START_PAYMENT = 'catlyn.ecommerce.orderagent.preStartPayment';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\OrderAgentEvent")
     *
     * @var string
     */
    const POST_START_PAYMENT = 'catlyn.ecommerce.orderagent.postStartPayment';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\OrderAgentEvent")
     *
     * @var string
     */
    const PRE_CANCEL_PAYMENT = 'catlyn.ecommerce.orderagent.preCancelPayment';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\OrderAgentEvent")
     *
     * @var string
     */
    const POST_CANCEL_PAYMENT = 'catlyn.ecommerce.orderagent.postCancelPayment';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\OrderAgentEvent")
     *
     * @var string
     */
    const FINGERPRINT_GENERATED = 'catlyn.ecommerce.orderagent.fingerPrintGenerated';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\OrderAgentEvent")
     *
     * @var string
     */
    const PRE_UPDATE_PAYMENT = 'catlyn.ecommerce.orderagent.preUpdatePayment';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\OrderAgentEvent")
     *
     * @var string
     */
    const POST_UPDATE_PAYMENT = 'catlyn.ecommerce.orderagent.postUpdatePayment';
}
