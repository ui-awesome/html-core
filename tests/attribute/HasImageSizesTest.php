<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\HasImageSizes;
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\ImageSizesProvider;
use uiawesome\html\helper\Attributes;
use UnitEnum;

/**
 * Unit tests for the {@see HasImageSizes} trait managing the `imagesizes` HTML attribute.
 *
 * {@see ImageSizesProvider} for test case data providers.
 */
#[Group('attribute')]
final class HasImageSizesTest extends TestCase
{
    public function testReturnEmptyWhenImagesizesAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasImageSizes;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingImagesizesAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasImageSizes;
        };

        self::assertNotSame(
            $instance,
            $instance->imagesizes(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(ImageSizesProvider::class, 'values')]
    public function testSetImagesizesAttributeValue(
        string|Stringable|UnitEnum|null $imagesizes,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttributes,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasImageSizes;
        };

        $instance = $instance->attributes($attributes)->imagesizes($imagesizes);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(ElementAttribute::IMAGESIZES),
            $message,
        );
        self::assertSame(
            $expectedRenderAttributes,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }
}
