<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\HasTarget;
use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\TargetProvider;
use uiawesome\html\helper\Attributes;
use UnitEnum;

/**
 * Unit tests for the {@see HasTarget} trait managing the `target` HTML attribute.
 *
 * {@see TargetProvider} for test case data providers.
 */
#[Group('attribute')]
final class HasTargetTest extends TestCase
{
    public function testReturnEmptyWhenTargetAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasTarget;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingTargetAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasTarget;
        };

        self::assertNotSame(
            $instance,
            $instance->target(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(TargetProvider::class, 'values')]
    public function testSetTargetAttributeValue(
        string|UnitEnum|null $target,
        array $attributes,
        string|UnitEnum|null $expectedValue,
        string $expectedRenderAttributes,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasTarget;
        };

        $instance = $instance->attributes($attributes)->target($target);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(Attribute::TARGET),
            $message,
        );
        self::assertSame(
            $expectedRenderAttributes,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingTarget(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasTarget;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                '_new',
                Attribute::TARGET->value,
                'name that does not start with "_", or _blank, _parent, _self or _top',
            ),
        );

        $instance->target('_new');
    }
}
