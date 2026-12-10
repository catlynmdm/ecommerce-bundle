<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\PricingManager\Condition;

use Catlyn\EcommerceBundle\PricingManager\ConditionInterface;

interface DateRangeInterface extends ConditionInterface
{
    public function setStarting(\DateTime $date): DateRangeInterface;

    public function setEnding(\DateTime $date): DateRangeInterface;

    public function getStarting(): ?\DateTime;

    public function getEnding(): ?\DateTime;
}
