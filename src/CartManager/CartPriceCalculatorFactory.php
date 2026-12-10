<?php

declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\CartManager;

use Catlyn\EcommerceBundle\EnvironmentInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CartPriceCalculatorFactory implements CartPriceCalculatorFactoryInterface
{
    protected EnvironmentInterface $environment;

    protected array $modificatorConfig;

    protected array $options;

    public function __construct(array $modificatorConfig, array $options = [])
    {
        $this->modificatorConfig = $modificatorConfig;

        $resolver = new OptionsResolver();
        $this->configureOptions($resolver);

        $this->options = $resolver->resolve($options);
    }

    protected function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setRequired('class');

        $resolver->setDefaults([
            'class' => CartPriceCalculator::class,
        ]);

        $resolver->setAllowedTypes('class', 'string');
    }

    public function create(EnvironmentInterface $environment, CartInterface $cart): CartPriceCalculatorInterface
    {
        $class = $this->options['class'];

        return new $class($environment, $cart, $this->modificatorConfig);
    }
}
