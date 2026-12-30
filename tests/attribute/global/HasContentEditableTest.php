<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute\global;

use BackedEnum;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\global\HasContentEditable;
use uiawesome\html\core\attribute\values\{ContentEditable, GlobalAttribute};
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\attribute\global\ContentEditableProvider;
use uiawesome\html\helper\Attributes;
use uiawesome\html\helper\exception\Message;
use UnitEnum;

/**
 * Unit tests for the {@see HasContentEditable} trait managing the `contenteditable` global HTML attribute.
 *
 * {@see ContentEditableProvider} for test case data providers.
 */
#[Group('global')]
final class HasContentEditableTest extends TestCase
{
    public function testReturnEmptyWhenContentEditableAttributeNotSet(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasContentEditable;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            'Should have no attributes set when no attribute is provided.',
        );
    }

    public function testReturnNewInstanceWhenSettingContentEditableAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasContentEditable;
        };

        self::assertNotSame(
            $instance,
            $instance->contentEditable(true),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    /**
     * @phpstan-param mixed[] $attributes
     */
    #[DataProviderExternal(ContentEditableProvider::class, 'values')]
    public function testSetContentEditableAttributeValue(
        bool|string|UnitEnum|null $contenteditable,
        array $attributes,
        bool|string|UnitEnum|null $expectedValue,
        string $expectedRenderAttribute,
        string $message,
    ): void {
        $instance = new class {
            use HasAttributes;
            use HasContentEditable;
        };

        $instance = $instance->attributes($attributes)->contentEditable($contenteditable);

        self::assertSame(
            $expectedValue,
            $instance->getAttribute(GlobalAttribute::CONTENTEDITABLE),
            $message,
        );
        self::assertSame(
            $expectedRenderAttribute,
            Attributes::render($instance->getAttributes()),
            $message,
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingContentEditable(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasContentEditable;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                GlobalAttribute::CONTENTEDITABLE->value,
                implode("', '", array_map(static fn(BackedEnum $case): string => $case->value, ContentEditable::cases())),
            ),
        );

        $instance->contentEditable('invalid-value');
    }
}
