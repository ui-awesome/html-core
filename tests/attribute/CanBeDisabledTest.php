<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\CanBeDisabled;
use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\DisabledProvider;
use uiawesome\html\helper\Attributes;

/**
 * Unit tests for the {@see CanBeDisabled} trait managing the `disabled` HTML attribute.
 *
 * {@see DisabledProvider} for test case data providers.
 */
#[Group('attribute')]
final class CanBeDisabledTest extends TestCase
{
    public function testReturnEmptyWhenDisabledAttributeNotSet(): void
    {
        $instance = new class {
            use CanBeDisabled;
            use HasAttributes;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingDisabledAttribute(): void
    {
        $instance = new class {
            use CanBeDisabled;
            use HasAttributes;
        };

        self::assertNotSame(
            $instance,
            $instance->disabled(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(DisabledProvider::class, 'values')]
    public function testSetDisabledAttributeValue(
        bool|null $disabled,
        array $attributes,
        bool|null $expectedValue,
        string $expectedRenderAttributes,
        string $message,
    ): void {
        $instance = new class {
            use CanBeDisabled;
            use HasAttributes;
        };

        $instance = $instance->attributes($attributes)->disabled($disabled);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(Attribute::DISABLED),
            $message,
        );
        self::assertSame(
            $expectedRenderAttributes,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }
}
