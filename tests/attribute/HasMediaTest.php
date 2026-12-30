<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\HasMedia;
use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\MediaProvider;
use uiawesome\html\helper\Attributes;
use UnitEnum;

/**
 * Unit tests for the {@see HasMedia} trait managing the `media` HTML attribute.
 *
 * {@see MediaProvider} for test case data providers.
 */
#[Group('attribute')]
final class HasMediaTest extends TestCase
{
    public function testReturnEmptyWhenMediaAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasMedia;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingMediaAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasMedia;
        };

        self::assertNotSame(
            $instance,
            $instance->media(''),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(MediaProvider::class, 'values')]
    public function testSetMediaAttributeValue(
        string|Stringable|UnitEnum|null $media,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttributes,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasMedia;
        };

        $instance = $instance->attributes($attributes)->media($media);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(Attribute::MEDIA),
            $message,
        );
        self::assertSame(
            $expectedRenderAttributes,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }
}
