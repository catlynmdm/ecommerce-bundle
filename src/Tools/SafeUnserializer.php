<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\Tools;

use Catlyn\EcommerceBundle\CartManager\AbstractCartCheckoutData;
use Catlyn\EcommerceBundle\CartManager\CartInterface;
use Catlyn\EcommerceBundle\CartManager\CartItemInterface;
use Catlyn\EcommerceBundle\Exception\UnserializeException;
use Catlyn\EcommerceBundle\Model\DefaultMockup;
use Catlyn\EcommerceBundle\PricingManager\ActionInterface;
use Catlyn\EcommerceBundle\PricingManager\ConditionInterface;
use Catlyn\EcommerceBundle\Type\Decimal;

/**
 * unserialize() with an explicit list of classes that may be restored.
 *
 * PHP's allowed_classes option takes exact class names only. To also allow subclasses and
 * implementations (project specific conditions, actions, carts, mockups), the class names in the
 * payload are read first and each one is checked against the allowed types; only those that pass
 * end up in allowed_classes. Any other class would become __PHP_Incomplete_Class, and a payload with
 * such an object is rejected as a whole with an UnserializeException.
 *
 * @internal
 */
final class SafeUnserializer
{
    /**
     * Value classes that may appear in any of the payloads below, matched by exact name.
     */
    public const VALUE_CLASSES = [
        \stdClass::class,
        \DateTime::class,
        \DateTimeImmutable::class,
        \DateTimeZone::class,
        \DateInterval::class,
        'Carbon\\Carbon',
        'Carbon\\CarbonImmutable',
        Decimal::class,
    ];

    private const MAX_DEPTH = 512;

    private const MAX_NODES = 200000;

    /**
     * @var string[] classes or interfaces from catlyn_ecommerce.unserialize_allowed_classes
     */
    private static array $configuredClasses = [];

    /**
     * @var string[] condition and action classes from catlyn_ecommerce.pricing_manager
     */
    private static array $pricingRuleClasses = [];

    /**
     * @var string[] cart classes from the cart factory options of the cart manager tenants
     */
    private static array $cartClasses = [];

    /**
     * Set from the bundle configuration when the bundle boots.
     *
     * @param string[] $configuredClasses
     * @param string[] $pricingRuleClasses
     * @param string[] $cartClasses
     */
    public static function configure(array $configuredClasses = [], array $pricingRuleClasses = [], array $cartClasses = []): void
    {
        self::$configuredClasses = array_values(array_unique(array_filter($configuredClasses, 'is_string')));
        self::$pricingRuleClasses = array_values(array_unique(array_filter($pricingRuleClasses, 'is_string')));
        self::$cartClasses = array_values(array_unique(array_filter($cartClasses, 'is_string')));
    }

    /**
     * Conditions and actions of a pricing rule.
     *
     * @throws UnserializeException
     */
    public static function unserializePricingRule(string $data): mixed
    {
        return self::unserialize(
            $data,
            [ConditionInterface::class, ActionInterface::class, ...self::$pricingRuleClasses, ...self::$configuredClasses],
            self::VALUE_CLASSES
        );
    }

    /**
     * A cart with its items and checkout data.
     *
     * @throws UnserializeException
     */
    public static function unserializeCart(string $data): mixed
    {
        return self::unserialize(
            $data,
            [CartInterface::class, CartItemInterface::class, AbstractCartCheckoutData::class, ...self::$cartClasses, ...self::$configuredClasses],
            self::VALUE_CLASSES
        );
    }

    /**
     * A product mockup from the mockup cache.
     *
     * @throws UnserializeException
     */
    public static function unserializeMockup(string $data): mixed
    {
        return self::unserialize($data, [DefaultMockup::class, ...self::$configuredClasses], self::VALUE_CLASSES);
    }

    /**
     * Restores scalars and arrays only. Any object in the payload rejects it.
     *
     * @throws UnserializeException
     */
    public static function unserializeScalars(string $data): mixed
    {
        return self::unserialize($data);
    }

    /**
     * @param string[] $allowedTypes classes or interfaces; they and their subclasses / implementations may be restored
     * @param string[] $allowedClasses classes that may be restored, matched by exact name
     *
     * @throws UnserializeException if the data is broken or holds a class that is not allowed
     */
    public static function unserialize(string $data, array $allowedTypes = [], array $allowedClasses = []): mixed
    {
        $allowed = self::allowedClassesIn($data, $allowedTypes, $allowedClasses);

        $warning = null;
        set_error_handler(static function (int $errno, string $errstr) use (&$warning): bool {
            $warning = $errstr;

            return true;
        });

        try {
            $value = unserialize($data, ['allowed_classes' => $allowed === [] ? false : $allowed]);
        } catch (\Throwable $e) {
            throw new UnserializeException('Serialized data could not be restored: ' . $e->getMessage(), 0, $e);
        } finally {
            restore_error_handler();
        }

        if ($value === false && $data !== serialize(false)) {
            throw new UnserializeException('Serialized data could not be restored' . ($warning ? ': ' . $warning : '.'));
        }

        $seen = [];
        $nodes = 0;
        self::assertNoIncompleteObjects($value, $seen, $nodes);

        return $value;
    }

    /**
     * The class names in the payload that may be restored.
     *
     * @param string[] $allowedTypes
     * @param string[] $allowedClasses
     *
     * @return string[]
     */
    public static function allowedClassesIn(string $data, array $allowedTypes = [], array $allowedClasses = []): array
    {
        if (!preg_match_all('/[OC]:\d+:"([^"]{1,1024})":\d+:\{/', $data, $matches)) {
            return [];
        }

        $exact = array_map('strtolower', $allowedClasses);
        $allowed = [];
        foreach (array_unique($matches[1]) as $name) {
            if (self::isAllowed($name, $allowedTypes, $exact)) {
                $allowed[] = $name;
            }
        }

        return $allowed;
    }

    /**
     * @param string[] $allowedTypes
     * @param string[] $exact lower case class names
     */
    private static function isAllowed(string $name, array $allowedTypes, array $exact): bool
    {
        if (!preg_match('/^[A-Za-z_\x80-\xff][A-Za-z0-9_\x80-\xff]*(\\\\[A-Za-z_\x80-\xff][A-Za-z0-9_\x80-\xff]*)*$/', $name)) {
            return false;
        }

        if (strcasecmp($name, '__PHP_Incomplete_Class') === 0) {
            return false;
        }

        if (in_array(strtolower($name), $exact, true)) {
            return true;
        }

        if ($allowedTypes === [] || !class_exists($name)) {
            return false;
        }

        foreach ($allowedTypes as $type) {
            if (is_a($name, $type, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param array<int, true> $seen
     *
     * @throws UnserializeException
     */
    private static function assertNoIncompleteObjects(mixed $value, array &$seen, int &$nodes, int $depth = 0): void
    {
        if ($depth > self::MAX_DEPTH || ++$nodes > self::MAX_NODES) {
            throw new UnserializeException('Serialized data is nested too deeply or too large.');
        }

        if (is_object($value)) {
            if ($value instanceof \__PHP_Incomplete_Class) {
                throw new UnserializeException('Serialized data holds a class that is not allowed.');
            }

            $id = spl_object_id($value);
            if (isset($seen[$id])) {
                return;
            }
            $seen[$id] = true;

            $value = (array) $value;
        }

        if (is_array($value)) {
            foreach ($value as $item) {
                if (is_array($item) || is_object($item)) {
                    self::assertNoIncompleteObjects($item, $seen, $nodes, $depth + 1);
                }
            }
        }
    }
}
