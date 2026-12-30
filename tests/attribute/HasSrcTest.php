<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\HasSrc;
use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\SrcProvider;
use uiawesome\html\helper\Attributes;
use UnitEnum;

/**
 * Unit tests for the {@see HasSrc} trait managing the `src` HTML attribute.
 *
 * {@see SrcProvider} for test case data providers.
 */
#[Group('attribute')]
final class HasSrcTest extends TestCase
{
    public function testReturnEmptyWhenSrcAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasSrc;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingSrcAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasSrc;
        };

        self::assertNotSame(
            $instance,
            $instance->src(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(SrcProvider::class, 'values')]
    public function testSetSrcAttributeValue(
        string|Stringable|UnitEnum|null $src,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttributes,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasSrc;
        };

        $instance = $instance->attributes($attributes)->src($src);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(Attribute::SRC),
            $message,
        );
        self::assertSame(
            $expectedRenderAttributes,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }
}
