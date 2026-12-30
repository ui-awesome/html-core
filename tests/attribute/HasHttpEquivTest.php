<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use BackedEnum;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\HasHttpEquiv;
use uiawesome\html\core\attribute\values\{ElementAttribute, HttpEquiv};
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\HttpEquivProvider;
use uiawesome\html\helper\Attributes;
use uiawesome\html\helper\exception\Message;
use UnitEnum;

/**
 * Unit tests for the {@see HasHttpEquiv} trait managing the `http-equiv` HTML attribute.
 *
 * {@see HttpEquivProvider} for test case data providers.
 */
#[Group('attribute')]
final class HasHttpEquivTest extends TestCase
{
    public function testReturnEmptyWhenHttpEquivAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasHttpEquiv;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingHttpEquivAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasHttpEquiv;
        };

        self::assertNotSame(
            $instance,
            $instance->httpEquiv(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(HttpEquivProvider::class, 'values')]
    public function testSetHttpEquivAttributeValue(
        string|Stringable|UnitEnum|null $httpEquiv,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttributes,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasHttpEquiv;
        };

        $instance = $instance->attributes($attributes)->httpEquiv($httpEquiv);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(ElementAttribute::HTTP_EQUIV),
            $message,
        );
        self::assertSame(
            $expectedRenderAttributes,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingHttpEquiv(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasHttpEquiv;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                ElementAttribute::HTTP_EQUIV->value,
                implode("', '", array_map(static fn(BackedEnum $case): string => $case->value, HttpEquiv::cases())),
            ),
        );

        $instance->httpEquiv('invalid-value');
    }
}
