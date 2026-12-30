<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use BackedEnum;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\HasDecoding;
use uiawesome\html\core\attribute\values\{Decoding, ElementAttribute};
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\DecodingProvider;
use uiawesome\html\helper\Attributes;
use uiawesome\html\helper\exception\Message;
use UnitEnum;

/**
 * Unit tests for the {@see HasDecoding} trait managing the `decoding` HTML attribute.
 *
 * {@see DecodingProvider} for test case data providers.
 */
#[Group('attribute')]
final class HasDecodingTest extends TestCase
{
    public function testReturnEmptyWhenDecodingAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasDecoding;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingDecodingAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasDecoding;
        };

        self::assertNotSame(
            $instance,
            $instance->decoding(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(DecodingProvider::class, 'values')]
    public function testSetDecodingAttributeValue(
        string|Stringable|UnitEnum|null $decoding,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttributes,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasDecoding;
        };

        $instance = $instance->attributes($attributes)->decoding($decoding);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(ElementAttribute::DECODING),
            $message,
        );
        self::assertSame(
            $expectedRenderAttributes,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingDecoding(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasDecoding;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                ElementAttribute::DECODING->value,
                implode("', '", array_map(static fn(BackedEnum $case): string => $case->value, Decoding::cases())),
            ),
        );

        $instance->decoding('invalid-value');
    }
}
