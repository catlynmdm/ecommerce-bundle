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

final class AdminEvents
{
    /**
     * Fired when values in filter definition get fetched
     *
     * @Event("Symfony\Component\EventDispatcher\GenericEvent")
     *
     * @var string
     */
    const GET_VALUES_FOR_FILTER_FIELD_PRE_SEND_DATA = 'catlyn.admin.ecommerce.getValuesForFilterFieldPreSendData';

    /**
     * Fired when filter fields get fetched
     *
     * @Event("Symfony\Component\EventDispatcher\GenericEvent")
     *
     * @var string
     */
    const GET_INDEX_FIELD_NAMES_PRE_SEND_DATA = 'catlyn.admin.ecommerce.getIndexFieldNamesPreSendData';
}
