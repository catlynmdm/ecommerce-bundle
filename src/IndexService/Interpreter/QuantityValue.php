<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\IndexService\Interpreter;

use Catlyn\EcommerceBundle\Traits\OptionsResolverTrait;
use Catlyn\Model\DataObject\QuantityValue\Unit;
use Symfony\Component\OptionsResolver\OptionsResolver;

class QuantityValue implements InterpreterInterface
{
    use OptionsResolverTrait;

    public function interpret(mixed $value, ?array $config = null): float|int|string|null
    {
        $config = $this->resolveOptions($config ?? []);

        if (!empty($value)) {
            if ($config['onlyValue']) {
                $unit = $value->getUnit();
                $value = $value->getValue();

                if ($unit instanceof Unit && $unit->getFactor()) {
                    $value *= $unit->getFactor();
                }

                return $value;
            } else {
                return $value->__toString();
            }
        }

        return null;
    }

    protected function configureOptionsResolver(string $resolverName, OptionsResolver $resolver): void
    {
        $resolver
            ->setDefault('onlyValue', false)
            ->setAllowedTypes('onlyValue', 'bool');
    }
}
