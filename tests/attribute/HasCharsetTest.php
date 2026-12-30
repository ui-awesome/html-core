<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use BackedEnum;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\HasCharset;
use uiawesome\html\core\attribute\values\{Charset, ElementAttribute};
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\CharsetProvider;
use uiawesome\html\helper\Attributes;
use uiawesome\html\helper\exception\Message;
use UnitEnum;

/**
 * Unit tests for the {@see HasCharset} trait managing the `charset` HTML attribute.
 *
 * {@see CharsetProvider} for test case data providers.
 */
#[Group('attribute')]
final class HasCharsetTest extends TestCase
{
    public function testReturnEmptyWhenCharsetAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasCharset;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingCharsetAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasCharset;
        };

        self::assertNotSame(
            $instance,
            $instance->charset(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(CharsetProvider::class, 'values')]
    public function testSetCharsetAttributeValue(
        string|Stringable|UnitEnum|null $charset,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttributes,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasCharset;
        };

        $instance = $instance->attributes($attributes)->charset($charset);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(ElementAttribute::CHARSET),
            $message,
        );
        self::assertSame(
            $expectedRenderAttributes,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingCharsetValue(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasCharset;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                ElementAttribute::CHARSET->value,
                implode("', '", array_map(static fn(BackedEnum $case): string => $case->value, Charset::cases())),
            ),
        );

        $instance->charset('invalid-value');
    }
}
