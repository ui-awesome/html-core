<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute\global;

use BackedEnum;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\global\HasDraggable;
use uiawesome\html\core\attribute\values\{Draggable, GlobalAttribute};
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\global\DraggableProvider;
use uiawesome\html\helper\Attributes;
use uiawesome\html\helper\exception\Message;
use UnitEnum;

/**
 * Unit tests for the {@see HasDraggable} trait managing the `draggable` global HTML attribute.
 *
 * {@see DraggableProvider} for test case data providers.
 */
#[Group('global')]
final class HasDraggableTest extends TestCase
{
    public function testReturnEmptyWhenDraggableAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasDraggable;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingDraggableAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasDraggable;
        };

        self::assertNotSame(
            $instance,
            $instance->draggable(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(DraggableProvider::class, 'values')]
    public function testSetDraggableAttributeValue(
        bool|string|UnitEnum|null $draggable,
        array $attributes,
        string|UnitEnum|null $expectedValue,
        string $expectedRenderAttribute,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasDraggable;
        };

        $instance = $instance->attributes($attributes)->draggable($draggable);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(GlobalAttribute::DRAGGABLE),
            $message,
        );
        self::assertSame(
            $expectedRenderAttribute,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingDraggable(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasDraggable;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                GlobalAttribute::DRAGGABLE->value,
                implode("', '", array_map(static fn(BackedEnum $case): string => $case->value, Draggable::cases())),
            ),
        );

        $instance->draggable('invalid-value');
    }
}
