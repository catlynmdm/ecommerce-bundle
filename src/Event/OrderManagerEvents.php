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

final class OrderManagerEvents
{
    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\OrderManagerEvent")
     *
     * @var string
     */
    const PRE_GET_OR_CREATE_ORDER_FROM_CART = 'catlyn.ecommerce.ordermanager.preGetOrCreateOrderFromCart';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\OrderManagerEvent")
     *
     * @var string
     */
    const PRE_UPDATE_ORDER = 'catlyn.ecommerce.ordermanager.preUpdateOrder';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\OrderManagerEvent")
     *
     * @var string
     */
    const POST_UPDATE_ORDER = 'catlyn.ecommerce.ordermanager.postUpdateOrder';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\OrderManagerItemEvent")
     *
     * @var string
     */
    const POST_CREATE_ORDER_ITEM = 'catlyn.ecommerce.ordermanager.postCreateOrderItem';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\OrderManagerItemEvent")
     *
     * @var string
     */
    const BUILD_ORDER_ITEM_KEY = 'catlyn.ecommerce.ordermanager.buildOrderItemKey';
}
