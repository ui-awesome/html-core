<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\HasPing;
use uiawesome\html\core\attribute\values\{Attribute, ElementAttribute};
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\PingProvider;
use uiawesome\html\helper\Attributes;
use UnitEnum;

/**
 * Unit tests for the {@see HasPing} trait managing the `ping` HTML attribute.
 *
 * {@see PingProvider} for test case data providers.
 */
#[Group('attribute')]
final class HasPingTest extends TestCase
{
    public function testReturnEmptyWhenPingAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasPing;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingPingAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasPing;
        };

        self::assertNotSame(
            $instance,
            $instance->ping('https://example.com/track'),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(PingProvider::class, 'values')]
    public function testSetPingAttributeValue(
        string|Stringable|UnitEnum|null $ping,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttributes,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasPing;
        };

        $instance = $instance->attributes($attributes)->ping($ping);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(ElementAttribute::PING),
            $message,
        );
        self::assertSame(
            $expectedRenderAttributes,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }
}
