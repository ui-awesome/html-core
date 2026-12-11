<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Tests\Element;

use BackedEnum;
use PHPForge\Support\ReflectionHelper;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Stringable;
use UIAwesome\Html\Attribute\Values\{
    Aria,
    ContentEditable,
    Data,
    Direction,
    Draggable,
    Event,
    Language,
    Role,
    Translate,
};
use UIAwesome\Html\Core\Element\BaseInline;
use UIAwesome\Html\Core\Tests\Support\Stub\{TagInline, TagInlineWithTokenValues};
use UIAwesome\Html\Interop\{Block, Inline, MetadataVoid, Voids};

/**
 * Unit tests for the {@see TagInline} class.
 */
#[Group('element')]
final class TagInlineTest extends TestCase
{
    public function testRenderWithAccesskey(): void
    {
        self::assertSame(
            <<<HTML
            <span accesskey="k"></span>
            HTML,
            TagInline::tag()
                ->accesskey('k')
                ->render(),
            "Failed asserting that element renders correctly with 'accesskey' attribute.",
        );
    }

    public function testRenderWithAddAriaAttribute(): void
    {
        self::assertSame(
            <<<HTML
            <span aria-pressed="true"></span>
            HTML,
            TagInline::tag()
                ->addAriaAttribute('pressed', true)
                ->render(),
            "Failed asserting that element renders correctly with 'addAriaAttribute()' method.",
        );
    }

    public function testRenderWithAddAriaAttributeUsingEnum(): void
    {
        self::assertSame(
            <<<HTML
            <span aria-pressed="true"></span>
            HTML,
            TagInline::tag()
                ->addAriaAttribute(Aria::PRESSED, true)
                ->render(),
            "Failed asserting that element renders correctly with 'addAriaAttribute()' method using enum.",
        );
    }

    public function testRenderWithAddDataAttribute(): void
    {
        self::assertSame(
            <<<HTML
            <span data-value="value"></span>
            HTML,
            TagInline::tag()
                ->addDataAttribute('value', 'value')
                ->render(),
            "Failed asserting that element renders correctly with 'addDataAttribute()' method.",
        );
    }

    public function testRenderWithAddDataAttributeUsingEnum(): void
    {
        self::assertSame(
            <<<HTML
            <span data-value="value"></span>
            HTML,
            TagInline::tag()
                ->addDataAttribute(Data::VALUE, 'value')
                ->render(),
            "Failed asserting that element renders correctly with 'addDataAttribute()' method using enum.",
        );
    }

    public function testRenderWithAddEvent(): void
    {
        self::assertSame(
            <<<HTML
            <span onclick="handleClick()"></span>
            HTML,
            TagInline::tag()
                ->addEvent(Event::CLICK, 'handleClick()')
                ->render(),
            "Failed asserting that element renders correctly with 'addEvent()' method.",
        );
    }

    public function testRenderWithAriaAttribute(): void
    {
        self::assertSame(
            <<<HTML
            <span aria-controls="modal-1" aria-hidden="false" aria-label="Close"></span>
            HTML,
            TagInline::tag()
                ->ariaAttributes(
                    [
                        'controls' => static fn(): string => 'modal-1',
                        'hidden' => false,
                        'label' => 'Close',
                    ],
                )
                ->render(),
            "Failed asserting that element renders correctly with 'ariaAttributes()' method.",
        );
    }

    public function testRenderWithAttributes(): void
    {
        self::assertSame(
            <<<HTML
            <span class="test-class"></span>
            HTML,
            TagInline::tag()
                ->attributes(['class' => 'test-class'])
                ->render(),
            "Failed asserting that element renders correctly with 'attributes()' method.",
        );
    }

    public function testRenderWithClass(): void
    {
        self::assertSame(
            <<<HTML
            <span class="test-class"></span>
            HTML,
            TagInline::tag()
                ->class('test-class')
                ->render(),
            "Failed asserting that element renders correctly with 'class' attribute.",
        );
    }

    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <span>Content</span>
            HTML,
            TagInline::tag()
                ->content('Content')
                ->render(),
            "Failed asserting that element renders correctly with 'content()' method.",
        );
    }

    public function testRenderWithContentEditable(): void
    {
        self::assertSame(
            <<<HTML
            <span contenteditable="true"></span>
            HTML,
            TagInline::tag()
                ->contentEditable(true)
                ->render(),
            "Failed asserting that element renders correctly with 'contentEditable' attribute.",
        );
    }

    public function testRenderWithContentEditableUsingEnum(): void
    {
        self::assertSame(
            <<<HTML
            <span contenteditable="true"></span>
            HTML,
            TagInline::tag()
                ->contentEditable(ContentEditable::TRUE)
                ->render(),
            "Failed asserting that element renders correctly with 'contentEditable' attribute using enum.",
        );
    }

    public function testRenderWithCustomTemplateWithoutPrefixAndSuffix(): void
    {
        self::assertSame(
            <<<HTML
            <p><span>content</span></p>
            HTML,
            TagInline::tag()
                ->content('content')
                ->template('<p>{tag}</p>')
                ->render(),
            'Failed asserting that the custom template is applied when prefix and suffix are empty.',
        );
    }

    public function testRenderWithCustomTokenValues(): void
    {
        self::assertSame(
            <<<HTML
            <span>Test content</span>
            <div class="custom-token">Custom content from token</div>
            HTML,
            TagInlineWithTokenValues::tag()
                ->content('Test content')
                ->template('{tag}\n{custom}')
                ->tokenValues(['{custom}' => '<div class="custom-token">Custom content from token</div>'])
                ->render(),
            'Failed asserting that element renders correctly with custom token values spread into template.',
        );
    }

    public function testRenderWithCustomTokenValuesAndPrefixSuffixInCustomTemplate(): void
    {
        self::assertSame(
            <<<HTML
            <b>S</b>|X|<i>P</i>|<span>content</span>
            HTML,
            TagInlineWithTokenValues::tag()
                ->content('content')
                ->prefix('P')
                ->prefixTag(Inline::I)
                ->suffix('S')
                ->suffixTag(Inline::B)
                ->template('{suffix}|{custom}|{prefix}|{tag}')
                ->tokenValues(['{custom}' => 'X'])
                ->render(),
            'Failed asserting that prefix, suffix and custom token values are placed where the template sets them.',
        );
    }

    public function testRenderWithCustomTokenValuesMissingFromDefaultTemplate(): void
    {
        self::assertSame(
            <<<HTML
            <span>content</span>
            HTML,
            TagInlineWithTokenValues::tag()
                ->content('content')
                ->tokenValues(['{unused}' => 'unused'])
                ->render(),
            'Failed asserting that token values absent from the template do not change the output.',
        );
    }

    public function testRenderWithCustomTokenValuesOverridingTagToken(): void
    {
        self::assertSame(
            'overridden',
            TagInlineWithTokenValues::tag()
                ->content('content')
                ->tokenValues(['{tag}' => 'overridden'])
                ->render(),
            "Failed asserting that a custom value for the '{tag}' token replaces the rendered tag.",
        );
    }

    public function testRenderWithDataAttributes(): void
    {
        self::assertSame(
            <<<HTML
            <span data-value="value"></span>
            HTML,
            TagInline::tag()
                ->dataAttributes(['value' => 'value'])
                ->render(),
            "Failed asserting that element renders correctly with 'dataAttributes()' method.",
        );
    }

    public function testRenderWithDefaultConfigurationMethodValues(): void
    {
        self::assertSame(
            <<<HTML
            <span class="default-class" title="default-title"></span>
            HTML,
            TagInline::tag(['class' => 'default-class', 'title' => 'default-title'])->render(),
            'Failed asserting that default configuration values are applied correctly.',
        );
    }

    public function testRenderWithDefaultTemplateSetExplicitly(): void
    {
        self::assertSame(
            <<<HTML
            <span>content</span>
            HTML,
            TagInline::tag()
                ->content('content')
                ->template("{prefix}\n{tag}\n{suffix}")
                ->render(),
            'Failed asserting that the empty prefix and suffix lines are dropped.',
        );
    }

    public function testRenderWithDefaultValues(): void
    {
        self::assertSame(
            <<<HTML
            <span></span>
            HTML,
            TagInline::tag()->render(),
            'Failed asserting that element renders correctly with default values.',
        );
    }

    public function testRenderWithDir(): void
    {
        self::assertSame(
            <<<HTML
            <span dir="rtl"></span>
            HTML,
            TagInline::tag()
                ->dir('rtl')
                ->render(),
            "Failed asserting that element renders correctly with 'dir' attribute.",
        );
    }

    public function testRenderWithDirUsingEnum(): void
    {
        self::assertSame(
            <<<HTML
            <span dir="rtl"></span>
            HTML,
            TagInline::tag()
                ->dir(Direction::RTL)
                ->render(),
            "Failed asserting that element renders correctly with 'dir' attribute using enum.",
        );
    }

    public function testRenderWithDraggable(): void
    {
        self::assertSame(
            <<<HTML
            <span draggable="true"></span>
            HTML,
            TagInline::tag()
                ->draggable(true)
                ->render(),
            "Failed asserting that element renders correctly with 'draggable' attribute.",
        );
    }

    public function testRenderWithDraggableUsingEnum(): void
    {
        self::assertSame(
            <<<HTML
            <span draggable="true"></span>
            HTML,
            TagInline::tag()
                ->draggable(Draggable::TRUE)
                ->render(),
            "Failed asserting that element renders correctly with 'draggable' attribute using enum.",
        );
    }

    public function testRenderWithEvents(): void
    {
        self::assertSame(
            <<<HTML
            <span onchange="handleChange()"></span>
            HTML,
            TagInline::tag()
                ->events(['change' => 'handleChange()'])
                ->render(),
            "Failed asserting that element renders correctly with 'events()' method.",
        );
    }

    public function testRenderWithHidden(): void
    {
        self::assertSame(
            <<<HTML
            <span hidden></span>
            HTML,
            TagInline::tag()
                ->hidden(true)
                ->render(),
            "Failed asserting that element renders correctly with 'hidden' attribute.",
        );
    }

    public function testRenderWithId(): void
    {
        self::assertSame(
            <<<HTML
            <span id="taginline"></span>
            HTML,
            TagInline::tag()
                ->id('taginline')
                ->render(),
            "Failed asserting that element renders correctly with 'id' attribute.",
        );
    }

    public function testRenderWithItemId(): void
    {
        self::assertSame(
            <<<HTML
            <span itemid="http://example.com/item"></span>
            HTML,
            TagInline::tag()
                ->itemId('http://example.com/item')
                ->render(),
            "Failed asserting that element renders correctly with 'itemId' attribute.",
        );
    }

    public function testRenderWithItemProp(): void
    {
        self::assertSame(
            <<<HTML
            <span itemprop="name"></span>
            HTML,
            TagInline::tag()
                ->itemProp('name')
                ->render(),
            "Failed asserting that element renders correctly with 'itemProp' attribute.",
        );
    }

    public function testRenderWithItemRef(): void
    {
        self::assertSame(
            <<<HTML
            <span itemref="additional-info"></span>
            HTML,
            TagInline::tag()
                ->itemRef('additional-info')
                ->render(),
            "Failed asserting that element renders correctly with 'itemRef' attribute.",
        );
    }

    public function testRenderWithItemScope(): void
    {
        self::assertSame(
            <<<HTML
            <span itemscope></span>
            HTML,
            TagInline::tag()
                ->itemScope(true)
                ->render(),
            "Failed asserting that element renders correctly with 'itemScope' attribute.",
        );
    }

    public function testRenderWithItemType(): void
    {
        self::assertSame(
            <<<HTML
            <span itemtype="http://schema.org/Person"></span>
            HTML,
            TagInline::tag()
                ->itemType('http://schema.org/Person')
                ->render(),
            "Failed asserting that element renders correctly with 'itemType' attribute.",
        );
    }

    public function testRenderWithLang(): void
    {
        self::assertSame(
            <<<HTML
            <span lang="es"></span>
            HTML,
            TagInline::tag()
                ->lang('es')
                ->render(),
            "Failed asserting that element renders correctly with 'lang' attribute.",
        );
    }

    public function testRenderWithLangUsingEnum(): void
    {
        self::assertSame(
            <<<HTML
            <span lang="es"></span>
            HTML,
            TagInline::tag()
                ->lang(Language::SPANISH)
                ->render(),
            "Failed asserting that element renders correctly with 'lang' attribute using enum.",
        );
    }

    public function testRenderWithLoadDefault(): void
    {
        $tag = TagInline::tag();

        self::assertEmpty(
            ReflectionHelper::invokeMethod($tag, 'loadDefault'),
            'Failed asserting that loading default definitions returns an empty array when no defaults are set.',
        );
    }

    public function testRenderWithMetadataVoidPrefixTag(): void
    {
        self::assertSame(
            <<<HTML
            <meta>
            <span>content</span>
            HTML,
            TagInline::tag()
                ->content('content')
                ->prefix('ignored')
                ->prefixTag(MetadataVoid::META)
                ->render(),
            'Failed asserting that a metadata void prefix tag renders without content or closing tag.',
        );
    }

    public function testRenderWithPrefixAndSuffix(): void
    {
        self::assertSame(
            <<<HTML
            <strong>Prefix</strong>
            <span>Content</span>
            <em>Suffix</em>
            HTML,
            TagInline::tag()
                ->content('Content')
                ->prefix('Prefix')
                ->prefixTag(Inline::STRONG)
                ->suffix('Suffix')
                ->suffixTag(Inline::EM)
                ->render(),
            "Failed asserting that element renders correctly with both 'prefix()' and 'suffix()' methods.",
        );
    }

    public function testRenderWithPrefixSetWithoutPrefixTag(): void
    {
        self::assertSame(
            <<<HTML
            Prefix content
            <span class="value"></span>
            HTML,
            TagInline::tag()
                ->class('value')
                ->prefix('Prefix content')
                ->render(),
            "Failed asserting that element renders correctly with 'prefix()' method.",
        );
    }

    public function testRenderWithPrefixTagUsingBlockTag(): void
    {
        self::assertSame(
            <<<HTML
            <div class="prefix-class" id="prefix-id">
            Prefix content
            </div>
            <span></span>
            HTML,
            TagInline::tag()->prefix('Prefix content')
                ->prefixAttributes(['id' => 'prefix-id'])
                ->prefixClass('prefix-class')
                ->prefixTag(Block::DIV)
                ->render(),
            "Failed asserting that element renders correctly with 'prefixTag()' method using a block tag.",
        );
    }

    public function testRenderWithPrefixTagWhenPrefixSet(): void
    {
        self::assertSame(
            <<<HTML
            <strong class="prefix-class" id="prefix-id">Prefix content</strong>
            <span></span>
            HTML,
            TagInline::tag()->prefix('Prefix content')
                ->prefixAttributes(['id' => 'prefix-id'])
                ->prefixClass('prefix-class')
                ->prefixTag(Inline::STRONG)
                ->render(),
            "Failed asserting that element renders correctly with 'prefixTag()' method.",
        );
    }

    public function testRenderWithRole(): void
    {
        self::assertSame(
            <<<HTML
            <span role="button"></span>
            HTML,
            TagInline::tag()
                ->role('button')
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithRoleUsingEnum(): void
    {
        self::assertSame(
            <<<HTML
            <span role="button"></span>
            HTML,
            TagInline::tag()
                ->role(Role::BUTTON)
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute using enum.",
        );
    }

    public function testRenderWithStringableContent(): void
    {
        $tag = new class extends BaseInline {
            protected function getTag(): BackedEnum
            {
                return Inline::SPAN;
            }

            protected function run(): string
            {
                return $this->buildElement(
                    new class implements Stringable {
                        public function __toString(): string
                        {
                            return 'stringable';
                        }
                    },
                );
            }
        };

        self::assertSame(
            <<<HTML
            <span>stringable</span>
            HTML,
            $tag::tag()->render(),
            'Failed asserting that Stringable content is cast to a string inside the tag.',
        );
    }

    public function testRenderWithStyle(): void
    {
        self::assertSame(
            <<<HTML
            <span style='value'></span>
            HTML,
            TagInline::tag()
                ->style('value')
                ->render(),
            "Failed asserting that element renders correctly with 'style' attribute.",
        );
    }

    public function testRenderWithSuffixSetWithoutSuffixTag(): void
    {
        self::assertSame(
            <<<HTML
            <span class="value"></span>
            Suffix content
            HTML,
            TagInline::tag()
                ->class('value')
                ->suffix('Suffix content')
                ->render(),
            "Failed asserting that element renders correctly with 'suffix()' method.",
        );
    }

    public function testRenderWithSuffixTagUsingBlockTag(): void
    {
        self::assertSame(
            <<<HTML
            <span></span>
            <div class="suffix-class" id="suffix-id">
            Suffix content
            </div>
            HTML,
            TagInline::tag()
                ->suffix('Suffix content')
                ->suffixAttributes(['id' => 'suffix-id'])
                ->suffixClass('suffix-class')
                ->suffixTag(Block::DIV)
                ->render(),
            "Failed asserting that element renders correctly with 'suffixTag()' method using a block tag.",
        );
    }

    public function testRenderWithSuffixTagWhenSuffixSet(): void
    {
        self::assertSame(
            <<<HTML
            <span></span>
            <strong class="suffix-class" id="suffix-id">Suffix content</strong>
            HTML,
            TagInline::tag()
                ->suffix('Suffix content')
                ->suffixAttributes(['id' => 'suffix-id'])
                ->suffixClass('suffix-class')
                ->suffixTag(Inline::STRONG)
                ->render(),
            "Failed asserting that element renders correctly with 'suffixTag()' method.",
        );
    }

    public function testRenderWithTabindex(): void
    {
        self::assertSame(
            <<<HTML
            <span tabindex="3"></span>
            HTML,
            TagInline::tag()
                ->tabIndex(3)
                ->render(),
            "Failed asserting that element renders correctly with 'tabindex' attribute.",
        );
    }

    public function testRenderWithTemplateFallbackWhenTemplateEmpty(): void
    {
        self::assertSame(
            <<<HTML
            Prefix content
            <span>Content</span>
            Suffix content
            HTML,
            TagInline::tag()
                ->content('Content')
                ->prefix('Prefix content')
                ->suffix('Suffix content')
                ->template('')
                ->render(),
            "Failed asserting that element renders correctly when 'template()' is empty.",
        );
    }

    public function testRenderWithTitle(): void
    {
        self::assertSame(
            <<<HTML
            <span title="value"></span>
            HTML,
            TagInline::tag()
                ->title('value')
                ->render(),
            "Failed asserting that element renders correctly with 'title' attribute.",
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <span></span>
            HTML,
            (string) TagInline::tag(),
            "Failed asserting that '__toString()' method renders correctly.",
        );
    }

    public function testRenderWithTranslate(): void
    {
        self::assertSame(
            <<<HTML
            <span translate="no"></span>
            HTML,
            TagInline::tag()
                ->translate('no')
                ->render(),
            "Failed asserting that element renders correctly with 'translate' attribute.",
        );
    }

    public function testRenderWithTranslateUsingEnum(): void
    {
        self::assertSame(
            <<<HTML
            <span translate="no"></span>
            HTML,
            TagInline::tag()
                ->translate(Translate::NO)
                ->render(),
            "Failed asserting that element renders correctly with 'translate' attribute using enum.",
        );
    }

    public function testRenderWithVoidPrefixTag(): void
    {
        self::assertSame(
            <<<HTML
            <img src="icon.svg" alt="Icon">
            <span></span>
            HTML,
            TagInline::tag()
                ->prefixAttributes(['src' => 'icon.svg', 'alt' => 'Icon'])
                ->prefixTag(Voids::IMG)
                ->render(),
            'Failed asserting that element renders correctly with a void prefix tag.',
        );
    }

    public function testRenderWithVoidSuffixTag(): void
    {
        self::assertSame(
            <<<HTML
            <span></span>
            <img src="icon.svg" alt="Icon">
            HTML,
            TagInline::tag()
                ->suffixAttributes(['src' => 'icon.svg', 'alt' => 'Icon'])
                ->suffixTag(Voids::IMG)
                ->render(),
            'Failed asserting that element renders correctly with a void suffix tag.',
        );
    }
}
