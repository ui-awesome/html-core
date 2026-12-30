<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute\global;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\global\HasTabindex;
use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\global\TabIndexProvider;
use uiawesome\html\helper\Attributes;

/**
 * Unit tests for the {@see HasTabindex} trait managing the `tabindex` global HTML attribute.
 *
 * {@see TabIndexProvider} for test case data providers.
 */
#[Group('global')]
final class HasTabIndexTest extends TestCase
{
    public function testReturnEmptyWhenTabIndexAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasTabindex;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingTabIndexAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasTabindex;
        };

        self::assertNotSame(
            $instance,
            $instance->tabIndex(1),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param int|string|null $tabIndex
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(TabIndexProvider::class, 'values')]
    public function testSetTabIndexAttributeValue(
        int|string|null $tabIndex,
        array $attributes,
        int|string|null $expectedValue,
        string $expectedRenderAttribute,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasTabindex;
        };

        $instance = $instance->attributes($attributes)->tabIndex($tabIndex);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(GlobalAttribute::TABINDEX),
            $message,
        );
        self::assertSame(
            $expectedRenderAttribute,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    #[DataProviderExternal(TabIndexProvider::class, 'invalidValues')]
    public function testThrowInvalidArgumentExceptionWhenSettingTabIndex(int|string $tabIndex): void
    {
        $instance = new class {
            use HasAttributes;
            use HasTabindex;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage($tabIndex, GlobalAttribute::TABINDEX->value, 'integer'),
        );

        $instance->tabIndex($tabIndex);
    }
}
