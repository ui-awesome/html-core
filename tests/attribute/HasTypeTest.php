<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use BackedEnum;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\HasType;
use uiawesome\html\core\attribute\values\{Attribute, Type};
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\TypeProvider;
use uiawesome\html\helper\Attributes;
use uiawesome\html\helper\exception\Message;
use UnitEnum;

/**
 * Unit tests for the {@see HasType} trait managing the `type` HTML attribute.
 *
 * {@see TypeProvider} for test case data providers.
 */
#[Group('attribute')]
final class HasTypeTest extends TestCase
{
    public function testReturnEmptyWhenTypeAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasType;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingTypeAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasType;
        };

        self::assertNotSame(
            $instance,
            $instance->type(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(TypeProvider::class, 'values')]
    public function testSetTypeAttributeValue(
        string|Stringable|UnitEnum|null $type,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttributes,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasType;
        };

        $instance = $instance->attributes($attributes)->type($type);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(Attribute::TYPE),
            $message,
        );
        self::assertSame(
            $expectedRenderAttributes,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingType(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasType;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                Attribute::TYPE->value,
                implode("', '", array_map(static fn(BackedEnum $case): string => $case->value, Type::cases())),
            ),
        );

        $instance->type('invalid-value');
    }
}
