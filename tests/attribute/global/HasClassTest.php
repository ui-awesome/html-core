<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute\global;

use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\global\HasClass;
use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\global\ClassProvider;
use uiawesome\html\helper\Attributes;
use UnitEnum;

/**
 * Unit tests for the {@see HasClass} trait managing the `class` global HTML attribute.
 *
 * {@see ClassProvider} for test case data providers.
 */
#[Group('global')]
final class HasClassTest extends TestCase
{
    public function testReturnEmptyWhenClassAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasClass;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingClassAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasClass;
        };

        self::assertNotSame(
            $instance,
            $instance->class(''),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param array<array{value: string|Stringable|UnitEnum|null, override?: bool}> $operations
     */
    #[DataProviderExternal(ClassProvider::class, 'values')]
    public function testSetClassAttributeValue(
        array $operations,
        string|null $expectedValue,
        string $expectedRenderAttribute,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasClass;
        };

        foreach ($operations as $operation) {
            $override = $operation['override'] ?? null;

            $instance = match ($override) {
                true => $instance->class($operation['value'], true),
                default => $instance->class($operation['value']),
            };
        }

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(GlobalAttribute::CLASS_CSS),
            $message,
        );
        self::assertSame(
            $expectedRenderAttribute,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }
}
