<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\PricingManager\Action;

use Catlyn\EcommerceBundle\PricingManager\ActionInterface;
use Catlyn\EcommerceBundle\PricingManager\EnvironmentInterface;

/**
 * Interface to identify actions that apply pricing actions on product level
 */
interface ProductActionInterface
{
    public function executeOnProduct(EnvironmentInterface $environment): ActionInterface;
}
