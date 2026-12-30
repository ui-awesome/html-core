<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\HasSizes;
use uiawesome\html\core\attribute\values\{Attribute, ElementAttribute};
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\SizesProvider;
use uiawesome\html\helper\Attributes;
use UnitEnum;

/**
 * Unit tests for the {@see HasSizes} trait managing the `sizes` HTML attribute.
 *
 * {@see SizesProvider} for test case data providers.
 */
#[Group('attribute')]
final class HasSizesTest extends TestCase
{
    public function testReturnEmptyWhenSizesAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasSizes;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingSizesAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasSizes;
        };

        self::assertNotSame(
            $instance,
            $instance->sizes(''),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(SizesProvider::class, 'values')]
    public function testSetSizesAttributeValue(
        string|Stringable|UnitEnum|null $sizes,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttributes,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasSizes;
        };

        $instance = $instance->attributes($attributes)->sizes($sizes);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(ElementAttribute::SIZES),
            $message,
        );
        self::assertSame(
            $expectedRenderAttributes,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }
}
