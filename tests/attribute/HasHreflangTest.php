<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\HasHreflang;
use uiawesome\html\core\attribute\values\{Attribute, ElementAttribute};
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\HreflangProvider;
use uiawesome\html\helper\Attributes;
use UnitEnum;

/**
 * Unit tests for the {@see HasHreflang} trait managing the `hreflang` HTML attribute.
 *
 * {@see HreflangProvider} for test case data providers.
 */
#[Group('attribute')]
final class HasHreflangTest extends TestCase
{
    public function testReturnEmptyWhenHreflangAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasHreflang;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingHreflangAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasHreflang;
        };

        self::assertNotSame(
            $instance,
            $instance->hreflang(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(HreflangProvider::class, 'values')]
    public function testSetHreflangAttributeValue(
        string|Stringable|UnitEnum|null $hreflang,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttributes,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasHreflang;
        };

        $instance = $instance->attributes($attributes)->hreflang($hreflang);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(ElementAttribute::HREFLANG),
            $message,
        );
        self::assertSame(
            $expectedRenderAttributes,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingHreflang(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasHreflang;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                'en_US',
                ElementAttribute::HREFLANG->value,
                'BCP 47 language tag',
            ),
        );

        $instance->hreflang('en_US');
    }
}
