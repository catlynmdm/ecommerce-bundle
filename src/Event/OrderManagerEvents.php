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
