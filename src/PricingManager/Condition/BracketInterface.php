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

interface BracketInterface extends ConditionInterface
{
    const OPERATOR_AND = 'and';

    const OPERATOR_OR = 'or';

    const OPERATOR_AND_NOT = 'and_not';

    /**
     * @param string $operator BracketInterface::OPERATOR_*
     *
     * @return $this
     */
    public function addCondition(ConditionInterface $condition, string $operator): static;

    /**
     * Returns all defined conditions with given type
     *
     *
     * @return ConditionInterface[]
     */
    public function getConditionsByType(string $typeClass): array;
}
