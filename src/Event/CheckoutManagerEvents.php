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

final class CheckoutManagerEvents
{
    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\CheckoutManagerStepsEvent")
     *
     * @var string
     */
    const PRE_COMMIT_STEP = 'catlyn.ecommerce.checkoutmanager.preCommitStep';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\CheckoutManagerStepsEvent")
     *
     * @var string
     */
    const POST_COMMIT_STEP = 'catlyn.ecommerce.checkoutmanager.postCommitStep';

    /**
     * @Event("Catlyn\EcommerceBundle\Event\Model\CheckoutManagerStepsEvent")
     *
     * @var string
     */
    const INITIALIZE_STEP_STATE = 'catlyn.ecommerce.checkoutmanager.initializeStepState';
}
