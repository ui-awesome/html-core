<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\element;

use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\element\concern\HasElementBuilder;
use uiawesome\html\core\Markup;
use uiawesome\html\core\tests\provider\ElementBuilderProvider;
use uiawesome\html\core\tests\support\stub\{TagInline, TagInlineWithTokenValues};
use uiawesome\html\helper\Template;

/**
 * Unit tests for the default template composition of the {@see HasElementBuilder} trait.
 *
 * Elements without prefix, suffix, custom template or extra token values return the rendered tag without calling
 * {@see Template::render()}, so these tests also pin the template behavior that this shortcut reproduces.
 *
 * {@see ElementBuilderProvider} for test case data providers.
 */
#[Group('element')]
final class ElementBuilderTest extends TestCase
{
    #[DataProviderExternal(ElementBuilderProvider::class, 'contents')]
    public function testDefaultTemplateReturnsTagUnchangedWhenPrefixAndSuffixAreEmpty(string $tag): void
    {
        self::assertSame(
            $tag,
            Template::render("{prefix}\n{tag}\n{suffix}", ['{prefix}' => '', '{tag}' => $tag, '{suffix}' => '']),
            'Failed asserting that the template keeps the tag and drops the empty prefix and suffix lines.',
        );
    }

    #[DataProviderExternal(ElementBuilderProvider::class, 'contents')]
    public function testRenderKeepsContentWithDefaultTemplate(string $content): void
    {
        self::assertSame(
            "<span>{$content}</span>",
            TagInline::tag()->content(new Markup($content))->render(),
            'Failed asserting that the content is rendered unchanged.',
        );
    }

    #[DataProviderExternal(ElementBuilderProvider::class, 'contents')]
    public function testRenderKeepsContentWithDefaultTemplateAndCustomTokenValues(string $content): void
    {
        self::assertSame(
            "<span>{$content}</span>",
            TagInlineWithTokenValues::tag()
                ->content(new Markup($content))
                ->tokenValues(['{custom}' => 'unused'])
                ->render(),
            'Failed asserting that the content is rendered unchanged.',
        );
    }
}
