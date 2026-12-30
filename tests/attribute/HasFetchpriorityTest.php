<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use BackedEnum;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\HasFetchpriority;
use uiawesome\html\core\attribute\values\{Attribute, Fetchpriority};
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\FetchpriorityProvider;
use uiawesome\html\helper\Attributes;
use uiawesome\html\helper\exception\Message;
use UnitEnum;

/**
 * Unit tests for the {@see HasFetchpriority} trait managing the `fetchpriority` HTML attribute.
 *
 * {@see FetchpriorityProvider} for test case data providers.
 */
#[Group('attribute')]
final class HasFetchpriorityTest extends TestCase
{
    public function testReturnEmptyWhenFetchpriorityAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasFetchpriority;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingFetchpriorityAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasFetchpriority;
        };

        self::assertNotSame(
            $instance,
            $instance->fetchpriority(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(FetchpriorityProvider::class, 'values')]
    public function testSetFetchpriorityAttributeValue(
        string|UnitEnum|null $fetchpriority,
        array $attributes,
        string|UnitEnum|null $expectedValue,
        string $expectedRenderAttributes,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasFetchpriority;
        };

        $instance = $instance->attributes($attributes)->fetchpriority($fetchpriority);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(Attribute::FETCHPRIORITY),
            $message,
        );
        self::assertSame(
            $expectedRenderAttributes,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingFetchpriority(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasFetchpriority;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                Attribute::FETCHPRIORITY->value,
                implode("', '", array_map(static fn(BackedEnum $case): string => $case->value, Fetchpriority::cases())),
            ),
        );

        $instance->fetchpriority('invalid-value');
    }
}
