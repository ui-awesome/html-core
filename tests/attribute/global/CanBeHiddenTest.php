<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute\global;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\global\CanBeHidden;
use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\global\HiddenProvider;
use uiawesome\html\helper\Attributes;
use uiawesome\html\helper\exception\Message;
use UnitEnum;

/**
 * Unit tests for the {@see CanBeHidden} trait managing the `hidden` global HTML attribute.
 *
 * {@see HiddenProvider} for test case data providers.
 */
#[Group('global')]
final class CanBeHiddenTest extends TestCase
{
    public function testReturnEmptyWhenHiddenAttributeNotSet(): void
    {
        $instance = new class {
            use CanBeHidden;
            use HasAttributes;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingHiddenAttribute(): void
    {
        $instance = new class {
            use CanBeHidden;
            use HasAttributes;
        };

        self::assertNotSame(
            $instance,
            $instance->hidden(true),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(HiddenProvider::class, 'values')]
    public function testSetHiddenAttributeValue(
        bool|string|UnitEnum|null $value,
        array $attributes,
        bool|string|UnitEnum|null $expectedValue,
        string $expectedRenderAttribute,
        string $message,
    ): void {
        $instance = new class {
            use CanBeHidden;
            use HasAttributes;
        };

        $instance = $instance->attributes($attributes)->hidden($value);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(GlobalAttribute::HIDDEN),
            $message,
        );
        self::assertSame(
            $expectedRenderAttribute,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingHidden(): void
    {
        $instance = new class {
            use CanBeHidden;
            use HasAttributes;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                GlobalAttribute::HIDDEN->value,
                "hidden', 'until-found",
            ),
        );

        $instance->hidden('invalid-value');
    }
}
