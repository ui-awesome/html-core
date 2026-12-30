<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use BackedEnum;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\HasCrossorigin;
use uiawesome\html\core\attribute\values\{Attribute, Crossorigin};
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\CrossoriginProvider;
use uiawesome\html\helper\Attributes;
use uiawesome\html\helper\exception\Message;
use UnitEnum;

/**
 * Unit tests for the {@see HasCrossorigin} trait managing the `crossorigin` HTML attribute.
 *
 * {@see CrossoriginProvider} for test case data providers.
 */
#[Group('attribute')]
final class HasCrossoriginTest extends TestCase
{
    public function testReturnEmptyWhenCrossoriginAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasCrossorigin;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingCrossoriginAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasCrossorigin;
        };

        self::assertNotSame(
            $instance,
            $instance->crossorigin('anonymous'),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(CrossoriginProvider::class, 'values')]
    public function testSetCrossoriginAttributeValue(
        string|UnitEnum|null $crossorigin,
        array $attributes,
        string|UnitEnum|null $expectedValue,
        string $expectedRenderAttributes,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasCrossorigin;
        };

        $instance = $instance->attributes($attributes)->crossorigin($crossorigin);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(Attribute::CROSSORIGIN),
            $message,
        );
        self::assertSame(
            $expectedRenderAttributes,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingCrossoriginValue(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasCrossorigin;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                Attribute::CROSSORIGIN->value,
                implode("', '", array_map(static fn(BackedEnum $case): string => $case->value, Crossorigin::cases())),
            ),
        );

        $instance->crossorigin('invalid-value');
    }
}
