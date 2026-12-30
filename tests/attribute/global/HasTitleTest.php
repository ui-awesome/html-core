<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute\global;

use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\global\HasTitle;
use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\global\TitleProvider;
use uiawesome\html\helper\Attributes;
use UnitEnum;

/**
 * Unit tests for the {@see HasTitle} trait managing the `title` global HTML attribute.
 *
 * {@see TitleProvider} for test case data providers.
 */
#[Group('global')]
final class HasTitleTest extends TestCase
{
    public function testReturnEmptyWhenTitleAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasTitle;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingTitleAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasTitle;
        };

        self::assertNotSame(
            $instance,
            $instance->title(''),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(TitleProvider::class, 'values')]
    public function testSetTitleAttributeValue(
        string|Stringable|UnitEnum|null $title,
        array $attributes,
        string|Stringable|UnitEnum|null $expectedValue,
        string $expectedRenderAttribute,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasTitle;
        };

        $instance = $instance->attributes($attributes)->title($title);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(GlobalAttribute::TITLE),
            $message,
        );
        self::assertSame(
            $expectedRenderAttribute,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }
}
