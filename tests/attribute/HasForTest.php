<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\HasFor;
use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\ForProvider;
use uiawesome\html\helper\Attributes;
use UnitEnum;

/**
 * Unit tests for the {@see HasFor} trait managing the `for` HTML attribute.
 *
 * {@see ForProvider} for test case data providers.
 */
#[Group('attribute')]
final class HasForTest extends TestCase
{
    public function testReturnEmptyWhenForAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasFor;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingForAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasFor;
        };

        self::assertNotSame(
            $instance,
            $instance->for(''),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(ForProvider::class, 'values')]
    public function testSetForAttributeValue(
        string|Stringable|UnitEnum|null $for,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttributes,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasFor;
        };

        $instance = $instance->attributes($attributes)->for($for);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(Attribute::FOR),
            $message,
        );
        self::assertSame(
            $expectedRenderAttributes,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingFor(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasFor;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                'price price',
                Attribute::FOR->value,
                'unique IDs separated by spaces',
            ),
        );

        $instance->for('price price');
    }
}
