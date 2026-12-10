<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\PricingManager\Rule;

use Catlyn\EcommerceBundle\PricingManager\Rule;
use Catlyn\EcommerceBundle\PricingManager\RuleInterface;

/**
 * @method Rule[] load()
 * @method Rule|false current()
 * @method \Catlyn\EcommerceBundle\PricingManager\Rule\Listing\Dao getDao()
 */
class Listing extends \Catlyn\Model\Listing\AbstractListing
{
    protected bool $validate = false;

    public function setValidation(bool $state): void
    {
        $this->validate = (bool)$state;
    }

    public function isValidOrderKey(string $key): bool
    {
        return in_array($key, ['prio', 'name']);
    }

    /**
     * @return RuleInterface[]
     */
    public function getRules(): array
    {
        return $this->getData();
    }

    /**
     * @param RuleInterface[] $rules
     *
     * @return $this
     */
    public function setRules(array $rules): static
    {
        return $this->setData($rules);
    }
}
