<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\mixin;

use Closure;
use InvalidArgumentException;
use Override;
use PHPForge\Support\Stub\{BackedInteger, BackedString};
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\core\tests\provider\mixin\HasAttributesProvider;
use uiawesome\html\core\tests\support\stub\TagInline;
use uiawesome\html\helper\exception\Message;

/**
 * Unit tests for the {@see HasAttributes} trait managing HTML attributes.
 *
 * {@see HasAttributesProvider} for test case data providers.
 */
#[Group('mixin')]
final class HasAttributesTest extends TestCase
{
    public function testAddAttributeValue(): void
    {
        $instance = new class {
            use HasAttributes;
        };

        $instance = $instance->addAttribute('id', 'my-id');

        self::assertSame(
            'my-id',
            $instance->getAttribute('id'),
            "Should return the correct 'id' attribute after adding it.",
        );
        self::assertSame(
            ['id' => 'my-id'],
            $instance->getAttributes(),
            'Should return the correct attributes after adding a single attribute.',
        );

        $instance = $instance->addAttribute(BackedString::VALUE, 'active-status');

        self::assertSame(
            'active-status',
            $instance->getAttribute(BackedString::VALUE),
            'Should return the value when using an enum key.',
        );
    }

    public function testAddAttributeWithNullValueRemovesAttribute(): void
    {
        $instance = new class {
            use HasAttributes;
        };

        $instance = $instance->addAttribute('id', 'my-id')->addAttribute('id', null);

        self::assertNull(
            $instance->getAttribute('id'),
            "Should return 'null' after adding the attribute with a 'null' value.",
        );
        self::assertSame(
            [],
            $instance->getAttributes(),
            "Should remove the attribute key when the value is 'null'.",
        );
    }

    public function testAddAttributeWithStringableValue(): void
    {
        $instance = new class {
            use HasAttributes;
        };

        $stringable = new class implements Stringable {
            #[Override]
            public function __toString(): string
            {
                return 'Stringable value';
            }
        };

        $instance = $instance->addAttribute('stringable', $stringable);

        self::assertSame(
            $stringable,
            $instance->getAttribute('stringable'),
            'Should handle Stringable objects correctly.',
        );
    }

    public function testAttributesMergeExistingValues(): void
    {
        $instance = new class {
            use HasAttributes;
        };

        $instance = $instance->attributes(['id' => 'my-id']);
        $instance = $instance->attributes(['class' => 'my-class']);
        $instance = $instance->attributes(['class' => 'new-class']);

        self::assertSame(
            [
                'id' => 'my-id',
                'class' => 'my-class new-class',
            ],
            $instance->getAttributes(),
            'Classes must accumulate.',
        );
        self::assertSame(
            ['id' => 'other'],
            $instance->attributes(['class' => null, 'id' => 'other'])->getAttributes(),
            "Any other value must be replaced, and 'null' must remove the attribute.",
        );
    }

    public function testAttributesValue(): void
    {
        $instance = new class {
            use HasAttributes;
        };

        self::assertEmpty(
            $instance->getAttributes(),
            "Should return an empty 'array' when no attributes are set.",
        );

        $instance = $instance->attributes(
            [
                'class' => 'my-class',
                'id' => 'my-id',
            ],
        );

        self::assertSame(
            [
                'class' => 'my-class',
                'id' => 'my-id',
            ],
            $instance->getAttributes(),
            'Should return the correct attributes after setting them.',
        );
    }

    public function testClassesAccumulateInEveryForm(): void
    {
        $tag = TagInline::tag()->class('a');

        $forms = [
            'array' => $tag->attributes(['class' => ['b']]),
            'enum' => $tag->addAttribute(GlobalAttribute::CLASS_CSS, 'b'),
            'name' => $tag->addAttribute('class', 'b'),
        ];

        foreach ($forms as $form => $both) {
            self::assertSame(
                '<span class="a b"></span>',
                $both->render(),
                "Class set as '{$form}' must join the ones there.",
            );
        }
    }

    public function testGetAttributeValue(): void
    {
        $instance = new class {
            use HasAttributes;
        };

        self::assertNull(
            $instance->getAttribute('id'),
            "Should return 'null' when no attributes are set.",
        );

        $instance = $instance->attributes(
            [
                'class' => 'my-class',
                'id' => 'my-id',
            ],
        );

        self::assertSame(
            'my-id',
            $instance->getAttribute('id'),
            "Should return the correct 'id' attribute after setting it.",
        );
        self::assertSame(
            'my-class',
            $instance->getAttribute('class'),
            "Should return the correct 'class' attribute after setting it.",
        );
        self::assertSame(
            'default-value',
            $instance->getAttribute('missing', 'default-value'),
            'Should return the default value when the attribute does not exist.',
        );
    }

    /**
     * @param Closure(TagInline): TagInline $configure
     */
    #[DataProviderExternal(HasAttributesProvider::class, 'lastValue')]
    public function testLastValueWinsInEveryForm(Closure $configure, string $expected): void
    {
        self::assertSame(
            "<span{$expected}></span>",
            $configure(TagInline::tag())->render(),
            'Group and full name must be the same attribute.',
        );
    }

    public function testRemoveAttributeValue(): void
    {
        $instance = new class {
            use HasAttributes;
        };

        $instance = $instance->attributes(
            [
                'class' => 'my-class',
                'id' => 'my-id',
            ],
        );
        $instance = $instance->removeAttribute('id');

        self::assertSame(
            ['class' => 'my-class'],
            $instance->getAttributes(),
            'Should return the attributes array after removing an attribute.',
        );
    }

    public function testReplaceAttributesReplacesExistingValues(): void
    {
        $instance = new class {
            use HasAttributes;
        };

        $original = $instance->attributes(['id' => 'my-id']);
        $replacement = $original->replaceAttributes(['class' => 'my-class']);

        self::assertSame(
            ['id' => 'my-id'],
            $original->getAttributes(),
            'Should keep the original attributes unchanged after explicit replacement.',
        );
        self::assertSame(
            ['class' => 'my-class'],
            $replacement->getAttributes(),
            'Should replace existing attributes through the explicit replacement API.',
        );
    }

    public function testReturnNewInstanceWhenSettingAttributes(): void
    {
        $instance = new class {
            use HasAttributes;
        };

        self::assertNotSame(
            $instance,
            $instance->attributes([]),
            'Should return a new instance when setting the attributes, ensuring immutability.',
        );
        self::assertNotSame(
            $instance,
            $instance->addAttribute('tests', ''),
            'Should return a new instance when adding an attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $instance,
            $instance->removeAttribute('tests'),
            'Should return a new instance when removing an attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $instance,
            $instance->replaceAttributes([]),
            'Should return a new instance when replacing attributes, ensuring immutability.',
        );
    }

    public function testThrowInvalidArgumentExceptionForAddAttributeEmptyKey(): void
    {
        $instance = new class {
            use HasAttributes;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::KEY_MUST_BE_NON_EMPTY_STRING->getMessage(),
        );

        $instance->addAttribute('', 'value');
    }

    public function testThrowInvalidArgumentExceptionForAddAttributeInvalidKey(): void
    {
        $instance = new class {
            use HasAttributes;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::KEY_MUST_BE_NON_EMPTY_STRING->getMessage(),
        );

        $instance->addAttribute(BackedInteger::VALUE, 'value');
    }

    public function testThrowInvalidArgumentExceptionForGetAttributeEmptyKey(): void
    {
        $instance = new class {
            use HasAttributes;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::KEY_MUST_BE_NON_EMPTY_STRING->getMessage(),
        );

        $instance->getAttribute('');
    }

    public function testThrowInvalidArgumentExceptionForGetAttributeInvalidKey(): void
    {
        $instance = new class {
            use HasAttributes;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::KEY_MUST_BE_NON_EMPTY_STRING->getMessage(),
        );

        $instance->getAttribute(BackedInteger::VALUE);
    }
}
