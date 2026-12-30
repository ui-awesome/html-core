<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\mixin;

use InvalidArgumentException;
use Override;
use PHPForge\Support\Stub\BackedInteger;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\interop\Block;
use uiawesome\html\core\Markup;
use uiawesome\html\core\mixin\HasSuffixCollection;
use uiawesome\html\helper\exception\Message;

/**
 * Unit tests for the {@see HasSuffixCollection} trait managing suffix content, tag, and attributes.
 */
#[Group('mixin')]
final class HasSuffixCollectionTest extends TestCase
{
    public function testGetSuffixAttributeValue(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        self::assertNull(
            $instance->getSuffixAttribute('id'),
            "Should return 'null' when no attributes are set.",
        );

        $instance = $instance->suffixAttributes(
            [
                'class' => 'suffix-class',
                'id' => 'suffix-id',
            ],
        );

        self::assertSame(
            'suffix-id',
            $instance->getSuffixAttribute('id'),
            "Should return the correct 'id' attribute after setting it.",
        );
        self::assertSame(
            'suffix-class',
            $instance->getSuffixAttribute('class'),
            "Should return the correct 'class' attribute after setting it.",
        );
        self::assertSame(
            'default-value',
            $instance->getSuffixAttribute('missing', 'default-value'),
            'Should return the default value when the suffix attribute does not exist.',
        );
    }

    public function testReturnNewInstanceWhenSettingSuffixCollection(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        self::assertNotSame(
            $instance,
            $instance->suffix(''),
            'Should return a new instance when setting the suffix, ensuring immutability.',
        );
        self::assertNotSame(
            $instance,
            $instance->suffixAttributes([]),
            'Should return a new instance when setting the suffix attributes, ensuring immutability.',
        );
        self::assertNotSame(
            $instance,
            $instance->suffixClass('class-name'),
            'Should return a new instance when setting the suffix class, ensuring immutability.',
        );
        self::assertNotSame(
            $instance,
            $instance->suffixRemoveAttribute('id'),
            'Should return a new instance when removing a suffix attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $instance,
            $instance->suffixSetAttribute('tests', ''),
            'Should return a new instance when setting a suffix attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $instance,
            $instance->suffixTag(false),
            'Should return a new instance when setting the suffix tag, ensuring immutability.',
        );
    }

    public function testSetSuffixClassValue(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        self::assertEmpty(
            $instance->getSuffixAttributes(),
            'Should return an empty array when no attributes are set.',
        );

        $instance = $instance->suffixClass('suffix-class');

        self::assertSame(
            'suffix-class',
            $instance->getSuffixAttribute('class', ''),
            'Should return the correct suffix class after setting it.',
        );

        $instance = $instance->suffixClass('suffix-class-1');

        self::assertSame(
            'suffix-class suffix-class-1',
            $instance->getSuffixAttribute('class', ''),
            'Should return the correct suffix class after setting it.',
        );

        $instance = $instance->suffixClass('override-class', true);

        self::assertSame(
            'override-class',
            $instance->getSuffixAttribute('class', ''),
            'Should return the correct suffix class after setting it.',
        );
    }

    public function testSetSuffixTagFalseValue(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        $instance = $instance->suffixTag(Block::DIV);

        $instance = $instance->suffixTag(false);

        self::assertFalse(
            $instance->getSuffixTag(),
            "Should return 'false' after setting the suffix tag to 'false'.",
        );
    }

    public function testSetSuffixTagValue(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        self::assertFalse(
            $instance->getSuffixTag(),
            "Should return 'false' when no tag is set.",
        );

        $instance = $instance->suffixTag(Block::DIV);

        self::assertSame(
            Block::DIV,
            $instance->getSuffixTag(),
            'Should return the correct suffix tag after setting it.',
        );
    }

    public function testSetSuffixValue(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        self::assertEmpty(
            $instance->getSuffix(),
            'Should return an empty string when no suffix is set.',
        );

        $instance = $instance->suffix('Suffix content');

        self::assertSame(
            'Suffix content',
            $instance->getSuffix(),
            'Should return the correct suffix after setting it.',
        );
    }

    public function testSuffixAttributesAccumulateClassesInAnyOrder(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        self::assertSame(
            'a b',
            $instance->suffixClass('a')->suffixAttributes(['class' => 'b'])->getSuffixAttribute('class'),
            'Array must not replace the class set before.',
        );
        self::assertSame(
            'b a',
            $instance->suffixAttributes(['class' => 'b'])->suffixClass('a')->getSuffixAttribute('class'),
            'Class must join the one of the array.',
        );
    }

    public function testSuffixAttributesPrefixSupport(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        $instance = $instance->suffixSetAttribute('label', 'label', 'aria-');

        self::assertSame(
            'label',
            $instance->getSuffixAttribute('label', null, 'aria-'),
            "Should read the prefixed 'aria-label' attribute when using the 'aria-' prefix.",
        );
        self::assertNull(
            $instance->getSuffixAttribute('label'),
            "Should not read the prefixed 'aria-label' attribute without the prefix.",
        );

        $instance = $instance->suffixAttributes(['describedby' => 'suffix-id'], 'aria-');

        self::assertSame(
            'suffix-id',
            $instance->getSuffixAttribute('describedby', null, 'aria-'),
            "Should set and read prefixed attributes via 'suffixAttributes()'.",
        );

        $instance = $instance->suffixRemoveAttribute('label', 'aria-');

        self::assertNull(
            $instance->getSuffixAttribute('label', null, 'aria-'),
            "Should remove the prefixed 'aria-label' attribute.",
        );
    }

    public function testSuffixAttributesValue(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        self::assertEmpty(
            $instance->getSuffixAttributes(),
            'Should return an empty array when no attributes are set.',
        );

        $instance = $instance->suffixAttributes(
            [
                'data-value' => '123',
                'id' => 'suffix-id',
            ],
        );

        self::assertSame(
            [
                'data-value' => '123',
                'id' => 'suffix-id',
            ],
            $instance->getSuffixAttributes(),
            'Should return the correct suffix attributes after setting them.',
        );
    }

    public function testSuffixAttributesWithExistingValues(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        $instance = $instance->suffixAttributes(
            [
                'id' => 'my-id',
            ],
        );
        $instance = $instance->suffixAttributes(
            [
                'class' => 'my-class',
                'id' => 'new-id',
            ],
        );

        self::assertSame(
            [
                'id' => 'new-id',
                'class' => 'my-class',
            ],
            $instance->getSuffixAttributes(),
            'Should merge new attributes with existing ones, overriding duplicates.',
        );
    }

    public function testSuffixContentEncodesTextAndKeepsMarkup(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        self::assertSame(
            'R&amp;D <b>&amp;</b>',
            $instance->suffix('R&D ', new Markup('<b>&amp;</b>'))->getSuffix(),
            'String must be text, and a renderable must keep its markup.',
        );
    }

    public function testSuffixRemoveAttributeValue(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        $instance = $instance->suffixAttributes(
            [
                'class' => 'my-class',
                'id' => 'my-id',
            ],
        );
        $instance = $instance->suffixRemoveAttribute('id');

        self::assertNull(
            $instance->getSuffixAttribute('id'),
            "Should return 'null' after removing the 'id' attribute.",
        );
    }

    public function testSuffixSetAttributeValue(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        $instance = $instance->suffixSetAttribute('id', 'suffix-id');

        self::assertSame(
            'suffix-id',
            $instance->getSuffixAttribute('id'),
            "Should return the correct 'id' attribute after setting it.",
        );
    }

    public function testSuffixSetAttributeWithClosureValue(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        $instance = $instance->suffixSetAttribute('event-test', static fn(): string => 'resolved-value');

        self::assertSame(
            ['event-test' => 'resolved-value'],
            $instance->getSuffixAttributes(),
            "Should return the correct 'event-test' attribute after setting it.",
        );
    }

    public function testSuffixSetAttributeWithNullValue(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        $instance = $instance->suffixSetAttribute('id', 'suffix-id');
        $instance = $instance->suffixSetAttribute('id', null);

        self::assertNull(
            $instance->getSuffixAttribute('id'),
            "Should return 'null' after setting the attribute to 'null'.",
        );
        self::assertSame(
            [],
            $instance->getSuffixAttributes(),
            "Should remove the attribute key when set to 'null'.",
        );
    }

    public function testSuffixSetAttributeWithStringableValue(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        $stringable = new class implements Stringable {
            #[Override]
            public function __toString(): string
            {
                return 'Stringable value';
            }
        };

        $instance = $instance->suffixSetAttribute('stringable', $stringable);

        self::assertSame(
            $stringable,
            $instance->getSuffixAttribute('stringable'),
            'Should handle Stringable objects correctly.',
        );
    }

    public function testSuffixWithStringableValue(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        $stringable = new class implements Stringable {
            #[Override]
            public function __toString(): string
            {
                return 'Stringable content';
            }
        };

        $instance = $instance->suffix($stringable);

        self::assertSame(
            'Stringable content',
            $instance->getSuffix(),
            'Should handle Stringable objects correctly.',
        );
    }

    public function testThrowInvalidArgumentExceptionForGetSuffixAttributeEmptyKey(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::KEY_MUST_BE_NON_EMPTY_STRING->getMessage(''),
        );

        $instance->getSuffixAttribute('');
    }

    public function testThrowInvalidArgumentExceptionForGetSuffixAttributeInvalidKey(): void
    {
        $instance = new class {
            use HasSuffixCollection;
        };

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::KEY_MUST_BE_NON_EMPTY_STRING->getMessage(2),
        );

        $instance->getSuffixAttribute(BackedInteger::VALUE);
    }
}
