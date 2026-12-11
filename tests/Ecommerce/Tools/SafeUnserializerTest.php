<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\Tests\Ecommerce\Tools;

use Catlyn\EcommerceBundle\CartManager\SessionCart;
use Catlyn\EcommerceBundle\CartManager\SessionCartItem;
use Catlyn\EcommerceBundle\Command\IndexService\AbstractIndexServiceCommand;
use Catlyn\EcommerceBundle\EventListener\SessionBagListener;
use Catlyn\EcommerceBundle\Exception\UnserializeException;
use Catlyn\EcommerceBundle\Model\AbstractProduct;
use Catlyn\EcommerceBundle\Model\DefaultMockup;
use Catlyn\EcommerceBundle\PricingManager\Action\CartDiscount;
use Catlyn\EcommerceBundle\PricingManager\Action\FreeShipping;
use Catlyn\EcommerceBundle\PricingManager\Action\ProductDiscount;
use Catlyn\EcommerceBundle\PricingManager\ActionInterface;
use Catlyn\EcommerceBundle\PricingManager\Condition\Bracket;
use Catlyn\EcommerceBundle\PricingManager\Condition\BracketInterface;
use Catlyn\EcommerceBundle\PricingManager\Condition\CartAmount;
use Catlyn\EcommerceBundle\PricingManager\Condition\DateRange;
use Catlyn\EcommerceBundle\PricingManager\Condition\VoucherToken;
use Catlyn\EcommerceBundle\PricingManager\ConditionInterface;
use Catlyn\EcommerceBundle\PricingManager\EnvironmentInterface;
use Catlyn\EcommerceBundle\PricingManager\Rule;
use Catlyn\EcommerceBundle\Tests\Support\Test\EcommerceTestCase;
use Catlyn\EcommerceBundle\Tools\SafeUnserializer;
use Catlyn\EcommerceBundle\Type\Decimal;

class SafeUnserializerTest extends EcommerceTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        UnserializeCanary::$instances = 0;
        SafeUnserializer::configure();
    }

    protected function tearDown(): void
    {
        SafeUnserializer::configure();
        parent::tearDown();
    }

    /**
     * The payload of a gadget chain: an object of a class nobody allowed, inside otherwise valid data.
     */
    private function withCanary(mixed $legit): string
    {
        return serialize([$legit, new UnserializeCanary()]);
    }

    private function assertRejected(callable $unserialize, string $payload): void
    {
        UnserializeCanary::$instances = 0;

        try {
            $unserialize($payload);
            $this->fail('The payload with a class that is not allowed was restored.');
        } catch (UnserializeException) {
        }

        $this->assertSame(0, UnserializeCanary::$instances, 'The class that is not allowed was instantiated.');
    }

    public function testScalarsRoundTrip(): void
    {
        $data = ['en' => 'Summer sale', 'de' => 'Sommerschlussverkauf', 'n' => [1, 2.5, true, null]];

        $this->assertSame($data, SafeUnserializer::unserializeScalars(serialize($data)));
        $this->assertFalse(SafeUnserializer::unserializeScalars(serialize(false)));
    }

    public function testScalarsRejectObjects(): void
    {
        $this->assertRejected([SafeUnserializer::class, 'unserializeScalars'], $this->withCanary(['en' => 'x']));
        $this->assertRejected([SafeUnserializer::class, 'unserializeScalars'], serialize(new \stdClass()));
    }

    public function testBrokenDataIsRejected(): void
    {
        $this->expectException(UnserializeException::class);
        SafeUnserializer::unserializeScalars('a:1:{i:0;s:5:"x');
    }

    public function testCustomSerializedFormatIsRejected(): void
    {
        $payload = 'C:' . strlen(UnserializeCanary::class) . ':"' . UnserializeCanary::class . '":0:{}';
        $this->assertRejected([SafeUnserializer::class, 'unserializePricingRule'], $payload);
    }

    private function buildCondition(): Bracket
    {
        $dateRange = new DateRange();
        $dateRange->setStarting(new \DateTime('2026-01-01'));
        $dateRange->setEnding(new \DateTime('2026-12-31'));

        $cartAmount = new CartAmount();
        $cartAmount->setLimit(100);

        $series = new \stdClass();
        $series->id = 7;
        $series->path = '/vouchers/summer';
        $voucherToken = new VoucherToken();
        $voucherToken->setAllowList([$series]);
        $voucherToken->setAllowListIds([7]);

        $bracket = new Bracket();
        $bracket->addCondition($dateRange, BracketInterface::OPERATOR_AND);
        $bracket->addCondition($cartAmount, BracketInterface::OPERATOR_AND);
        $bracket->addCondition($voucherToken, BracketInterface::OPERATOR_OR);
        $bracket->addCondition(new ProjectCondition(), BracketInterface::OPERATOR_AND);

        return $bracket;
    }

    /**
     * @return ActionInterface[]
     */
    private function buildActions(): array
    {
        $cartDiscount = new CartDiscount();
        $cartDiscount->setPercent(10);
        $productDiscount = new ProductDiscount();
        $productDiscount->setAmount(5);

        return [$cartDiscount, $productDiscount, new FreeShipping()];
    }

    public function testPricingRuleRoundTrip(): void
    {
        $condition = $this->buildCondition();
        $restored = SafeUnserializer::unserializePricingRule(serialize($condition));

        $this->assertInstanceOf(Bracket::class, $restored);
        $this->assertEquals($condition, $restored);
        $this->assertInstanceOf(\DateTime::class, $restored->getConditionsByType(DateRange::class)[0]->getStarting());
        $this->assertInstanceOf(ProjectCondition::class, $restored->getConditionsByType(ProjectCondition::class)[0]);

        $actions = $this->buildActions();
        $this->assertEquals($actions, SafeUnserializer::unserializePricingRule(serialize($actions)));
    }

    public function testPricingRuleRejectsOtherClasses(): void
    {
        $this->assertRejected([SafeUnserializer::class, 'unserializePricingRule'], $this->withCanary($this->buildCondition()));

        // inside a condition, in a property
        $voucherToken = new VoucherToken();
        $voucherToken->setAllowList([new UnserializeCanary()]);
        UnserializeCanary::$instances = 0;
        $this->assertRejected([SafeUnserializer::class, 'unserializePricingRule'], serialize($voucherToken));
    }

    public function testConfiguredClassesAreAllowed(): void
    {
        $payload = serialize([new CartAmount(), new ProjectValue()]);

        try {
            SafeUnserializer::unserializePricingRule($payload);
            $this->fail('A class that is not configured was restored.');
        } catch (UnserializeException) {
        }

        SafeUnserializer::configure([ProjectValue::class]);
        $this->assertInstanceOf(ProjectValue::class, SafeUnserializer::unserializePricingRule($payload)[1]);

        // a class from the condition / action mapping
        SafeUnserializer::configure([], [ProjectValue::class]);
        $this->assertInstanceOf(ProjectValue::class, SafeUnserializer::unserializePricingRule($payload)[1]);
    }

    public function testLegacyPimcoreClassNamesStillWork(): void
    {
        $legacy = 'Pimcore\\Bundle\\EcommerceFrameworkBundle\\PricingManager\\Condition\\CartAmount';
        $cartAmount = new CartAmount();
        $cartAmount->setLimit(50);
        $payload = str_replace(
            'O:' . strlen(CartAmount::class) . ':"' . CartAmount::class . '"',
            'O:' . strlen($legacy) . ':"' . $legacy . '"',
            serialize($cartAmount)
        );

        $restored = SafeUnserializer::unserializePricingRule($payload);
        $this->assertInstanceOf(CartAmount::class, $restored);
        $this->assertSame(50.0, $restored->getLimit());
    }

    public function testRuleLoadsStoredConditionAndActions(): void
    {
        $rule = new Rule();
        $rule->setValue('label', serialize(['en' => 'Summer sale']));
        $rule->setValue('active', true);
        $rule->setValue('condition', serialize($this->buildCondition()));
        $rule->setValue('actions', serialize($this->buildActions()));

        $this->assertSame('Summer sale', $rule->getLabel('en'));
        $this->assertInstanceOf(Bracket::class, $rule->getCondition());
        $this->assertCount(3, $rule->getActions());
        $this->assertTrue($rule->getActive());
    }

    public function testRuleWithForeignClassIsDisabled(): void
    {
        $label = $this->withCanary(['en' => 'x']);
        $actions = $this->withCanary(new CartDiscount());
        UnserializeCanary::$instances = 0;

        $rule = new Rule();
        $rule->setValue('active', true);
        $rule->setValue('label', $label);
        $rule->setValue('condition', serialize($this->buildCondition()));
        $rule->setValue('actions', $actions);

        $this->assertSame(0, UnserializeCanary::$instances);
        $this->assertSame([], $rule->getActions());
        $this->assertFalse($rule->getActive());
        $this->assertFalse($rule->check($this->createMock(EnvironmentInterface::class)));

        // saving new actions from the admin makes it usable again
        $rule->setActions($this->buildActions());
        $this->assertTrue($rule->getActive());
    }

    public function testRuleWithForeignConditionIsDisabled(): void
    {
        $condition = serialize(new UnserializeCanary());
        UnserializeCanary::$instances = 0;

        $rule = new Rule();
        $rule->setValue('active', true);
        $rule->setValue('condition', $condition);
        $rule->setValue('actions', serialize($this->buildActions()));

        $this->assertSame(0, UnserializeCanary::$instances);
        $this->assertNull($rule->getCondition());
        $this->assertFalse($rule->getActive());
        $this->assertFalse($rule->check($this->createMock(EnvironmentInterface::class)));
    }

    private function buildCart(): SessionCart
    {
        $product = $this->getMockBuilder(AbstractProduct::class)->getMock();
        $product->method('getId')->willReturn(42);

        $cart = new SessionCart();
        $cart->setId('sesscart_test');
        $cart->addItem($product, 2);
        $cart->setCheckoutData('delivery', 'express');

        return $cart;
    }

    public function testCartRoundTrip(): void
    {
        $cart = $this->buildCart();
        $restored = SafeUnserializer::unserializeCart(serialize($cart));

        $this->assertInstanceOf(SessionCart::class, $restored);
        $this->assertSame('sesscart_test', $restored->getId());
        $this->assertInstanceOf(SessionCartItem::class, $restored->getItem('42'));
        $this->assertSame(2, $restored->getItem('42')->getCount());
        $this->assertSame($restored, $restored->getItem('42')->getCart());
        $this->assertSame('express', $restored->getCheckoutData('delivery'));
    }

    public function testCartRejectsOtherClasses(): void
    {
        $cart = $this->buildCart();
        $cart->setCheckoutData('note', 'x');
        $payload = str_replace('s:1:"x";', serialize(new UnserializeCanary()), serialize($cart));

        $this->assertRejected([SafeUnserializer::class, 'unserializeCart'], $payload);
    }

    public function testSessionDropsCartWithOtherClasses(): void
    {
        $bag = $this->buildSession()->getBag(SessionBagListener::ATTRIBUTE_BAG_CART);
        $bag->set('carts', [
            'sesscart_test' => serialize($this->buildCart()),
            'evil' => $this->withCanary($this->buildCart()),
            'broken' => 'O:3:"Foo',
        ]);
        (new \ReflectionProperty(SessionCart::class, 'unserializedCarts'))->setValue(null, null);
        UnserializeCanary::$instances = 0;

        try {
            $carts = SessionCart::getAllCartsForUser(-1);
        } finally {
            (new \ReflectionProperty(SessionCart::class, 'unserializedCarts'))->setValue(null, null);
        }

        $this->assertSame(['sesscart_test'], array_keys($carts));
        $this->assertSame(0, UnserializeCanary::$instances);
        $this->assertSame(['sesscart_test'], array_keys($bag->get('carts')));
    }

    public function testMockupRoundTrip(): void
    {
        $mockup = new DefaultMockup(5, ['name' => 'Shirt', 'price' => 12.5], [['fieldname' => 'category', 'dest' => 3, 'type' => 'object']]);

        $this->assertEquals($mockup, SafeUnserializer::unserializeMockup(serialize($mockup)));
    }

    public function testMockupRejectsOtherClasses(): void
    {
        $mockup = new DefaultMockup(5, ['name' => 'x'], []);
        $payload = str_replace('s:1:"x";', serialize(new UnserializeCanary()), serialize($mockup));

        $this->assertRejected([SafeUnserializer::class, 'unserializeMockup'], $payload);
    }

    public function testValueClassesAreAllowed(): void
    {
        $value = [new \DateTimeImmutable('2026-06-01'), Decimal::create(12.5), new \stdClass()];

        $this->assertEquals($value, SafeUnserializer::unserializePricingRule(serialize($value)));
    }

    public function testIndexQueueRows(): void
    {
        $decode = new \ReflectionMethod(AbstractIndexServiceCommand::class, 'decodeRow');
        $row = ['id' => 12, 'tenants' => ['default', 'b2b']];

        $this->assertSame($row, $decode->invoke(null, json_encode($row)));
        // serialized by an older version
        $this->assertSame($row, $decode->invoke(null, serialize($row)));

        $this->expectException(UnserializeException::class);
        $decode->invoke(null, serialize(['id' => 12, 'tenants' => [new UnserializeCanary()]]));
    }
}

/**
 * Counts every instance PHP creates of it, also those restored by unserialize().
 */
class UnserializeCanary
{
    public static int $instances = 0;

    public string $marker = 'gadget';

    public function __construct()
    {
        self::$instances++;
    }

    public function __wakeup(): void
    {
        self::$instances++;
    }

    public function __unserialize(array $data): void
    {
        self::$instances++;
    }
}

/**
 * A project specific condition, allowed because it implements ConditionInterface.
 */
class ProjectCondition implements ConditionInterface
{
    public function check(EnvironmentInterface $environment): bool
    {
        return true;
    }

    public function toJSON(): string
    {
        return '{}';
    }

    public function fromJSON(string $string): ConditionInterface
    {
        return $this;
    }
}

class ProjectValue
{
    public int $value = 1;
}
