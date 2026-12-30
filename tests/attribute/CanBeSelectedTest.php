<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\CanBeSelected;
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\SelectedProvider;
use uiawesome\html\helper\Attributes;

/**
 * Unit tests for the {@see CanBeSelected} trait managing the `selected` HTML attribute.
 *
 * {@see SelectedProvider} for test case data providers.
 */
#[Group('attribute')]
final class CanBeSelectedTest extends TestCase
{
    public function testReturnEmptyWhenSelectedAttributeNotSet(): void
    {
        $instance = new class {
            use CanBeSelected;
            use HasAttributes;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingSelectedAttribute(): void
    {
        $instance = new class {
            use CanBeSelected;
            use HasAttributes;
        };

        self::assertNotSame(
            $instance,
            $instance->selected(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(SelectedProvider::class, 'values')]
    public function testSetSelectedAttributeValue(
        bool|null $selected,
        array $attributes,
        bool|null $expectedValue,
        string $expectedRenderAttributes,
        string $message,
    ): void {
        $instance = new class {
            use CanBeSelected;
            use HasAttributes;
        };

        $instance = $instance->attributes($attributes)->selected($selected);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(ElementAttribute::SELECTED),
            $message,
        );
        self::assertSame(
            $expectedRenderAttributes,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }
}
