<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\HasRel;
use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\RelProvider;
use uiawesome\html\helper\Attributes;
use UnitEnum;

/**
 * Unit tests for the {@see HasRel} trait managing the `rel` HTML attribute.
 *
 * {@see RelProvider} for test case data providers.
 */
#[Group('attribute')]
final class HasRelTest extends TestCase
{
    public function testReturnEmptyWhenRelAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasRel;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingRelAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasRel;
        };

        self::assertNotSame(
            $instance,
            $instance->rel(''),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(RelProvider::class, 'values')]
    public function testSetRelAttributeValue(
        string|Stringable|UnitEnum|null $rel,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttribute,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasRel;
        };

        $instance = $instance->attributes($attributes)->rel($rel);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(Attribute::REL),
            $message,
        );
        self::assertSame(
            $expectedRenderAttribute,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingRel(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasRel;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                'next NEXT',
                Attribute::REL->value,
                'unique link types separated by spaces',
            ),
        );

        $instance->rel('next NEXT');
    }
}
