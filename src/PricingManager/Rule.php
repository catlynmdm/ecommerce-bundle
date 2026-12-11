<?php

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\PricingManager;

use Catlyn\EcommerceBundle\Exception\UnserializeException;
use Catlyn\EcommerceBundle\Factory;
use Catlyn\EcommerceBundle\PricingManager\Action\CartActionInterface;
use Catlyn\EcommerceBundle\PricingManager\Action\ProductActionInterface;
use Catlyn\EcommerceBundle\PricingManager\Condition\BracketInterface;
use Catlyn\EcommerceBundle\PricingManager\Rule\Dao;
use Catlyn\EcommerceBundle\Tools\SafeUnserializer;
use Catlyn\Cache\RuntimeCache;
use Catlyn\Logger;
use Catlyn\Model\AbstractModel;
use Catlyn\Model\Exception\NotFoundException;

/**
 * @method Dao getDao()
 */
class Rule extends AbstractModel implements RuleInterface
{
    const ATTRIBUTE_BEHAVIOR_ADDITIVE = 'additiv';

    const ATTRIBUTE_BEHAVIOR_LASTRULE = 'stopExecute';

    protected ?int $id = null;

    protected string $name;

    /**
     * @var string[]
     */
    protected array $label = [];

    /**
     * @var string[]
     */
    protected array $description = [];

    protected ?ConditionInterface $condition = null;

    /**
     * @var ActionInterface[]
     */
    protected array $action = [];

    protected string $behavior = self::ATTRIBUTE_BEHAVIOR_ADDITIVE;

    protected bool $active = false;

    protected int $prio = 0;

    /**
     * Stored parts (condition, actions) that could not be restored safely; while any is set the rule never applies.
     *
     * @var array<string, true>
     */
    protected array $unreadable = [];

    public static function getById(int $id): Rule|RuleInterface|null
    {
        $cacheKey = Dao::TABLE_NAME . '_' . $id;

        try {
            $rule = RuntimeCache::get($cacheKey);
        } catch (\Exception $e) {
            try {
                $ruleClass = get_called_class();
                /** @var Rule $rule */
                $rule = new $ruleClass();
                $rule->getDao()->getById($id);

                RuntimeCache::set($cacheKey, $rule);
            } catch (NotFoundException $ex) {
                Logger::debug($ex->getMessage());

                return null;
            }
        }

        return $rule;
    }

    /**
     * load model with serializes data from db
     *
     *
     * @return $this
     *
     * @internal
     */
    public function setValue(string $key, mixed $value, bool $ignoreEmptyValues = false): static
    {
        $method = 'set' . $key;
        if (method_exists($this, $method)) {
            switch (strtolower($method)) {
                // localized fields: arrays of strings, no objects
                case 'setlabel':
                case 'setdescription':
                    try {
                        $value = is_string($value) ? SafeUnserializer::unserializeScalars($value) : null;
                    } catch (UnserializeException $e) {
                        Logger::error(sprintf('Pricing rule %s: %s of the rule is not readable: %s', $this->getId(), $key, $e->getMessage()));
                        $value = null;
                    }
                    if (is_array($value)) {
                        $this->$key = $value;
                    }

                    return $this;

                    // conditions and actions: only condition, action and value classes
                case 'setactions':
                case 'setcondition':
                    if (!is_string($value) || $value === '') {
                        return $this;
                    }

                    try {
                        $value = SafeUnserializer::unserializePricingRule($value);
                    } catch (UnserializeException $e) {
                        // never run a rule with a dropped condition or action: it could apply to everything
                        Logger::error(sprintf('Pricing rule %s is disabled, its %s are not readable: %s', $this->getId(), $key, $e->getMessage()));
                        $this->unreadable[$key] = true;

                        return $this;
                    }

                    if ($value === false || $value === null) {
                        return $this;
                    }

                    $valid = strtolower($method) === 'setcondition'
                        ? $value instanceof ConditionInterface
                        : is_array($value) && array_filter($value, fn ($action) => !$action instanceof ActionInterface) === [];
                    if (!$valid) {
                        Logger::error(sprintf('Pricing rule %s is disabled, its %s have an unexpected type.', $this->getId(), $key));
                        $this->unreadable[$key] = true;

                        return $this;
                    }
            }
            $this->$method($value);
        }

        return $this;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     *
     * @return $this
     */
    public function setLabel(string $label, ?string $locale = null): static
    {
        $this->label[$this->getLanguage($locale)] = $label;

        return $this;
    }

    public function getLabel(?string $locale = null): string
    {
        return $this->label[$this->getLanguage($locale)] ?? '';
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    /**
     *
     * @return $this
     */
    public function setDescription(string $description, ?string $locale = null): static
    {
        $this->description[$this->getLanguage($locale)] = $description;

        return $this;
    }

    public function getDescription(?string $locale = null): ?string
    {
        return $this->description[$this->getLanguage($locale)] ?? null;
    }

    public function setBehavior(string $behavior): static
    {
        $this->behavior = $behavior;

        return $this;
    }

    public function getBehavior(): string
    {
        return $this->behavior;
    }

    public function setActive(bool $active): static
    {
        $this->active = (bool) $active;

        return $this;
    }

    public function getActive(): bool
    {
        return $this->active && $this->unreadable === [];
    }

    public function setCondition(ConditionInterface $condition): static
    {
        $this->condition = $condition;
        unset($this->unreadable['condition']);

        return $this;
    }

    public function getCondition(): ?ConditionInterface
    {
        return $this->condition;
    }

    /**
     * @param ActionInterface[] $action
     *
     * @return $this
     */
    public function setActions(array $action): static
    {
        $this->action = $action;
        unset($this->unreadable['actions']);

        return $this;
    }

    /**
     * @return ActionInterface[]
     */
    public function getActions(): array
    {
        return $this->action;
    }

    public function setPrio(int $prio): static
    {
        $this->prio = (int)$prio;

        return $this;
    }

    public function getPrio(): int
    {
        return $this->prio;
    }

    /**
     * @return $this
     */
    public function save(): static
    {
        $this->getDao()->save();

        return $this;
    }

    /**
     * delete item
     */
    public function delete(): void
    {
        $this->getDao()->delete();
    }

    /**
     * test all conditions if this rule is valid
     *
     *
     */
    public function check(EnvironmentInterface $environment): bool
    {
        if ($this->unreadable !== []) {
            return false;
        }

        $condition = $this->getCondition();
        if ($condition) {
            return $condition->check($environment);
        }

        return true;
    }

    /**
     * checks if rule has at least one action that changes product price (and not cart price)
     *
     */
    public function hasProductActions(): bool
    {
        foreach ($this->getActions() as $action) {
            if ($action instanceof ProductActionInterface) {
                return true;
            }
        }

        return false;
    }

    /**
     * checks if rule has at least one action that changes cart price
     *
     */
    public function hasCartActions(): bool
    {
        foreach ($this->getActions() as $action) {
            if ($action instanceof CartActionInterface) {
                return true;
            }
        }

        return false;
    }

    public function executeOnProduct(EnvironmentInterface $environment): static
    {
        foreach ($this->getActions() as $action) {
            if ($action instanceof ProductActionInterface) {
                $action->executeOnProduct($environment);
            }
        }

        return $this;
    }

    public function executeOnCart(EnvironmentInterface $environment): static
    {
        foreach ($this->getActions() as $action) {
            if ($action instanceof CartActionInterface) {
                $action->executeOnCart($environment);
            }
        }

        return $this;
    }

    /**
     * gets current language
     *
     *
     */
    protected function getLanguage(?string $language = null): string
    {
        if ($language) {
            return (string) $language;
        }

        return Factory::getInstance()->getEnvironment()->getSystemLocale();
    }

    /**
     *
     * @return ConditionInterface[]
     */
    public function getConditionsByType(string $typeClass): array
    {
        $conditions = [];

        $rootCondition = $this->getCondition();
        if ($rootCondition instanceof BracketInterface) {
            $conditions = $rootCondition->getConditionsByType($typeClass);
        } elseif ($rootCondition instanceof $typeClass) {
            $conditions[] = $rootCondition;
        }

        return $conditions;
    }
}
