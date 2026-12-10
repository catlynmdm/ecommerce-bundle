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

use Catlyn\EcommerceBundle\CartManager\CartPriceModificator\ShippingInterface;
use Catlyn\EcommerceBundle\PricingManager\ActionInterface;
use Catlyn\EcommerceBundle\PricingManager\EnvironmentInterface;
use Catlyn\EcommerceBundle\Type\Decimal;

class FreeShipping implements ActionInterface, CartActionInterface
{
    public function executeOnCart(EnvironmentInterface $environment): ActionInterface
    {
        $priceCalculator = $environment->getCart()->getPriceCalculator();

        $list = $priceCalculator->getModificators();
        foreach ($list as &$modificator) {
            // remove shipping charge
            if ($modificator instanceof ShippingInterface) {
                $modificator->setCharge(Decimal::zero());
                $priceCalculator->calculate(true);
            }
        }

        return $this;
    }

    public function toJSON(): string
    {
        return json_encode([
            'type' => 'FreeShipping',
        ]);
    }

    public function fromJSON(string $string): ActionInterface
    {
        return $this;
    }
}
