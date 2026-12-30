<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\mixin;

use Override;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\contracts\RenderableInterface;
use uiawesome\html\core\Markup;
use uiawesome\html\core\mixin\{HasAttributes, HasContent};
use uiawesome\html\core\tests\provider\mixin\ContentValueProvider;
use uiawesome\html\core\tests\support\stub\{ContentInteger, ContentString, ContentUnit, TagBlockWithDefaults};
use UnitEnum;

/**
 * Unit tests for the {@see HasContent} trait managing text and markup inside an element.
 *
 * {@see ContentValueProvider} for test case data providers.
 */
#[Group('mixin')]
final class HasContentTest extends TestCase
{
    public function testAccumulateMixedContent(): void
    {
        $instance = new class {
            use HasContent;
        };

        // chain methods to test accumulation order and mixed encoding
        $instance = $instance
            ->content('Name: ')
            ->content(new Markup('<strong>John & Doe</strong>'))
            ->content(' (Verified)');

        self::assertSame(
            'Name: <strong>John & Doe</strong> (Verified)',
            $instance->getContent(),
            'Should accumulate content sequentially, encoding only the text.',
        );
    }

    public function testAppendElementOnItsOwnLine(): void
    {
        $list = new class extends TagBlockWithDefaults {
            public function item(string $markup): static
            {
                return $this->appendElement(new Markup($markup));
            }
        };

        self::assertSame(
            "<li>1</li>\n<li>2</li>",
            $list->item('<li>1</li>')->item('<li>2</li>')->getContent(),
            'Line break must come only between two elements.',
        );
    }

    public function testAppendMarkupOfRenderables(): void
    {
        $original = new class {
            use HasContent;
        };
        $element = new class implements RenderableInterface {
            public int $calls = 0;

            #[Override]
            public function __toString(): string
            {
                return 'string cast';
            }

            #[Override]
            public function render(): string
            {
                $this->calls++;

                return '<i>&amp;</i>';
            }
        };

        self::assertSame(
            'Tea &amp; <i>&amp;</i><b>&amp;</b>',
            $original->content('Tea & ', $element, new Markup('<b>&amp;</b>'))->getContent(),
            'Text must be encoded, and an element must render its own markup.',
        );
        self::assertSame(
            1,
            $element->calls,
            'Element must render exactly once.',
        );
        self::assertSame(
            '',
            $original->getContent(),
            'Appending must not mutate the original content.',
        );
    }

    /**
     * @param list<string|Stringable|UnitEnum> $values
     */
    #[DataProviderExternal(ContentValueProvider::class, 'values')]
    public function testAppendNormalizedContentImmutably(array $values, string $expected): void
    {
        $original = new class {
            use HasContent;
        };

        $initial = $original->content('prefix:');
        $result = $initial->content(...$values);

        $chained = $result
            ->content(new Markup('<strong>&raw;</strong>'))
            ->content(ContentInteger::ZERO, ContentString::ENTITIES, ContentUnit::GUIDANCE);

        self::assertNotSame(
            $initial,
            $result,
            'Content must return a new instance even without arguments.',
        );
        self::assertSame(
            '',
            $original->getContent(),
            'The original instance must remain empty.',
        );
        self::assertSame(
            'prefix:',
            $initial->getContent(),
            'Existing content must not be mutated.',
        );
        self::assertSame(
            "prefix:{$expected}",
            $result->getContent(),
            'Values must be normalized and encoded once in order.',
        );
        self::assertSame(
            'prefix:' . $expected . '<strong>&raw;</strong>0&amp;amp; &amp;#60; &amp;quot;GUIDANCE',
            $chained->getContent(),
            'Chained calls must encode enum content and keep markup.',
        );
    }

    public function testClearContentClonesEmptyInstances(): void
    {
        $original = new class {
            use HasContent;
        };

        $cleared = $original->clearContent();
        $clearedAgain = $cleared->clearContent();

        self::assertNotSame(
            $original,
            $cleared,
            'Clearing empty content must still clone.',
        );
        self::assertNotSame(
            $cleared,
            $clearedAgain,
            'Repeated clearing must still clone.',
        );
        self::assertSame(
            '',
            $clearedAgain->getContent(),
            'Repeated clearing must retain empty content.',
        );
    }

    public function testClearContentPreservesOriginalAndAttributes(): void
    {
        $instance = new class {
            use HasAttributes;
            use HasContent;
        };

        $original = $instance
            ->content('<before>&')
            ->content(new Markup('<strong>raw</strong>'))
            ->addAttribute('data-state', 'kept');
        $cleared = $original->clearContent();

        self::assertNotSame(
            $original,
            $cleared,
            'Clearing content must return a new instance.',
        );
        self::assertSame(
            '',
            $cleared->getContent(),
            'Clearing must remove text and markup.',
        );
        self::assertSame(
            '&lt;before&gt;&amp;<strong>raw</strong>',
            $original->getContent(),
            'Clearing a clone must preserve the original content.',
        );
        self::assertSame(
            'kept',
            $cleared->getAttribute('data-state'),
            'Clearing must preserve attributes.',
        );
        self::assertSame(
            '&lt;after&gt;&amp;<em>raw</em>',
            $cleared->content('<after>&')->content(new Markup('<em>raw</em>'))->getContent(),
            'Appending after clearing must encode text and keep markup.',
        );
        self::assertSame(
            '',
            $cleared->getContent(),
            'Appending must not mutate the cleared instance.',
        );
    }

    public function testReturnEmptyStringWhenContentNotSet(): void
    {
        $instance = new class {
            use HasContent;
        };

        self::assertSame(
            '',
            $instance->getContent(),
            "Should return an empty 'string' when no content is set.",
        );
    }

    public function testReturnNewInstanceWhenSettingContent(): void
    {
        $instance = new class {
            use HasContent;
        };

        self::assertNotSame(
            $instance,
            $instance->content('test'),
            'Should return a new instance when setting content, ensuring immutability.',
        );
    }

    public function testSetContentWithEncoding(): void
    {
        $instance = new class {
            use HasContent;
        };

        // test content encoding
        $instance = $instance->content('<script>alert("xss")</script>');

        self::assertSame(
            '&lt;script&gt;alert("xss")&lt;/script&gt;',
            $instance->getContent(),
            "Should encode special characters when using 'content()'.",
        );
    }
}
