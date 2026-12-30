<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute\global;

use BackedEnum;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\global\HasAutocapitalize;
use uiawesome\html\core\attribute\values\{Autocapitalize, GlobalAttribute};
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\global\AutocapitalizeProvider;
use uiawesome\html\helper\Attributes;
use uiawesome\html\helper\exception\Message;
use UnitEnum;

/**
 * Unit tests for the {@see HasAutocapitalize} trait managing the `autocapitalize` global HTML attribute.
 *
 * {@see AutocapitalizeProvider} for test case data providers.
 */
#[Group('global')]
final class HasAutocapitalizeTest extends TestCase
{
    public function testReturnEmptyWhenAutocapitalizeAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasAutocapitalize;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingAutocapitalizeAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasAutocapitalize;
        };

        self::assertNotSame(
            $instance,
            $instance->autocapitalize(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(AutocapitalizeProvider::class, 'values')]
    public function testSetAutocapitalizeAttributeValue(
        string|UnitEnum|null $autocapitalize,
        array $attributes,
        string|UnitEnum|null $expectedValue,
        string $expectedRenderAttribute,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasAutocapitalize;
        };

        $instance = $instance->attributes($attributes)->autocapitalize($autocapitalize);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(GlobalAttribute::AUTOCAPITALIZE),
            $message,
        );
        self::assertSame(
            $expectedRenderAttribute,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingAutocapitalize(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasAutocapitalize;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                GlobalAttribute::AUTOCAPITALIZE->value,
                implode("', '", array_map(static fn(BackedEnum $case): string => $case->value, Autocapitalize::cases())),
            ),
        );

        $instance->autocapitalize('invalid-value');
    }
}
