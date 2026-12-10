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

use Catlyn\EcommerceBundle\Factory;
use Catlyn\EcommerceBundle\PricingManager\ConditionInterface;
use Catlyn\EcommerceBundle\PricingManager\EnvironmentInterface;

class Tenant implements ConditionInterface
{
    /**
     * @var string[]
     */
    protected array $tenant;

    public function check(EnvironmentInterface $environment): bool
    {
        $currentTenant = Factory::getInstance()->getEnvironment()->getCurrentCheckoutTenant();

        return in_array($currentTenant, $this->getTenant());
    }

    public function toJSON(): string
    {
        // basic
        $json = [
            'type' => 'Tenant', 'tenant' => implode(',', $this->getTenant()),
        ];

        return json_encode($json);
    }

    public function fromJSON(string $string): ConditionInterface
    {
        $json = json_decode($string);

        $this->setTenant(explode(',', $json->tenant));

        return $this;
    }

    /**
     * @return string[]
     */
    public function getTenant(): array
    {
        return $this->tenant;
    }

    /**
     * @param string[] $tenant
     *
     * @return $this
     */
    public function setTenant(array $tenant): static
    {
        $this->tenant = $tenant;

        return $this;
    }
}
