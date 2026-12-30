<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute\global;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\global\HasId;
use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\global\IdProvider;
use uiawesome\html\helper\Attributes;
use UnitEnum;

/**
 * Unit tests for the {@see HasId} trait managing the `id` global HTML attribute.
 *
 * {@see IdProvider} for test case data providers.
 */
#[Group('global')]
final class HasIdTest extends TestCase
{
    public function testReturnEmptyWhenIdAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasId;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingIdAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasId;
        };

        self::assertNotSame(
            $instance,
            $instance->id(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(IdProvider::class, 'values')]
    public function testSetIdAttributeValue(
        string|Stringable|UnitEnum|null $id,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttribute,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasId;
        };

        $instance = $instance->attributes($attributes)->id($id);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(GlobalAttribute::ID),
            $message,
        );
        self::assertSame(
            $expectedRenderAttribute,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingId(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasId;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                'main content',
                GlobalAttribute::ID->value,
                'text without whitespace',
            ),
        );

        $instance->id('main content');
    }
}
