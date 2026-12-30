<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute\global;

use BackedEnum;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\global\HasPopover;
use uiawesome\html\core\attribute\values\{GlobalAttribute, Popover};
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\global\PopoverProvider;
use uiawesome\html\helper\Attributes;
use uiawesome\html\helper\exception\Message;
use UnitEnum;

/**
 * Unit tests for the {@see HasPopover} trait managing the `popover` global HTML attribute.
 *
 * {@see PopoverProvider} for test case data providers.
 */
#[Group('global')]
final class HasPopoverTest extends TestCase
{
    public function testReturnEmptyWhenPopoverAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasPopover;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingPopoverAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasPopover;
        };

        self::assertNotSame(
            $instance,
            $instance->popover(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(PopoverProvider::class, 'values')]
    public function testSetPopoverAttributeValue(
        string|UnitEnum|null $popover,
        array $attributes,
        string|UnitEnum|null $expectedValue,
        string $expectedRenderAttribute,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasPopover;
        };

        $instance = $instance->attributes($attributes)->popover($popover);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(GlobalAttribute::POPOVER),
            $message,
        );
        self::assertSame(
            $expectedRenderAttribute,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingPopover(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasPopover;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                GlobalAttribute::POPOVER->value,
                implode("', '", array_map(static fn(BackedEnum $case): string => $case->value, Popover::cases())),
            ),
        );

        $instance->popover('invalid-value');
    }
}
