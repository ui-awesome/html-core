<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\HasImageSrcSet;
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\ImageSrcSetProvider;
use uiawesome\html\helper\Attributes;
use UnitEnum;

/**
 * Unit tests for the {@see HasImageSrcSet} trait managing the `imagesrcset` HTML attribute.
 *
 * {@see ImageSrcSetProvider} for test case data providers.
 */
#[Group('attribute')]
final class HasImageSrcSetTest extends TestCase
{
    public function testReturnEmptyWhenImagesrcsetAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasImageSrcSet;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingImagesrcsetAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasImageSrcSet;
        };

        self::assertNotSame(
            $instance,
            $instance->imagesrcset(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(ImageSrcSetProvider::class, 'values')]
    public function testSetImagesrcsetAttributeValue(
        string|Stringable|UnitEnum|null $imagesrcset,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttributes,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasImageSrcSet;
        };

        $instance = $instance->attributes($attributes)->imagesrcset($imagesrcset);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(ElementAttribute::IMAGESRCSET),
            $message,
        );
        self::assertSame(
            $expectedRenderAttributes,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }
}
