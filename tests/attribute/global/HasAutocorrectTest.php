<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute\global;

use BackedEnum;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\global\HasAutocorrect;
use uiawesome\html\core\attribute\values\{Autocorrect, GlobalAttribute};
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\global\AutocorrectProvider;
use uiawesome\html\helper\Attributes;
use uiawesome\html\helper\exception\Message;
use UnitEnum;

/**
 * Unit tests for the {@see HasAutocorrect} trait managing the `autocorrect` global HTML attribute.
 *
 * {@see AutocorrectProvider} for test case data providers.
 */
#[Group('global')]
final class HasAutocorrectTest extends TestCase
{
    public function testReturnEmptyWhenAutocorrectAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasAutocorrect;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingAutocorrectAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasAutocorrect;
        };

        self::assertNotSame(
            $instance,
            $instance->autocorrect(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(AutocorrectProvider::class, 'values')]
    public function testSetAutocorrectAttributeValue(
        string|UnitEnum|null $autocorrect,
        array $attributes,
        string|UnitEnum|null $expectedValue,
        string $expectedRenderAttribute,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasAutocorrect;
        };

        $instance = $instance->attributes($attributes)->autocorrect($autocorrect);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(GlobalAttribute::AUTOCORRECT),
            $message,
        );
        self::assertSame(
            $expectedRenderAttribute,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingAutocorrect(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasAutocorrect;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                GlobalAttribute::AUTOCORRECT->value,
                implode("', '", array_map(static fn(BackedEnum $case): string => $case->value, Autocorrect::cases())),
            ),
        );

        $instance->autocorrect('invalid-value');
    }
}
