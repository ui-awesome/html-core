<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests;

use BackedEnum;
use Closure;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\exception\Message;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Block, Inline, Voids};
use uiawesome\html\core\Markup;
use uiawesome\html\core\tests\provider\{
    BlockProvider,
    InlineProvider,
    ListsProvider,
    RootProvider,
    TableProvider,
    VoidProvider,
};
use uiawesome\html\core\tests\support\stub\ContentUnit;

/**
 * Unit tests for the {@see Html} class.
 *
 * {@see BlockProvider}, {@see InlineProvider}, {@see ListsProvider}, {@see RootProvider}, {@see TableProvider}, and
 * {@see VoidProvider} for test case data providers.
 */
#[Group('html')]
final class HtmlTest extends TestCase
{
    public function testContentEncodesTextAndKeepsMarkup(): void
    {
        self::assertSame(
            '&lt;b&gt;Tea &amp; coffee&lt;/b&gt;',
            Html::content('<b>Tea & coffee</b>'),
            'String must be text.',
        );
        self::assertSame(
            '<b>Tea &amp; coffee</b>',
            Html::content(new Markup('<b>Tea &amp; coffee</b>')),
            'Renderable must keep its markup.',
        );
        self::assertSame(
            'GUIDANCE',
            Html::content(ContentUnit::GUIDANCE),
            'Pure enum must give its name.',
        );
    }

    public function testLinesSkipEmptyBlocks(): void
    {
        self::assertSame(
            "<br>\n0\n<hr>",
            Html::lines('', '<br>', '', '0', '<hr>'),
            'Every block with content must have its own line.',
        );
        self::assertSame(
            '',
            Html::lines('', ''),
            'Empty blocks must give nothing.',
        );
    }

    #[DataProviderExternal(BlockProvider::class, 'blockTags')]
    public function testRenderBeginWithBlockTag(BackedEnum $tag, string $expectedTagName): void
    {
        $separator = $tag === Block::PRE || $tag === Block::TEXT_AREA ? '' : "\n";

        self::assertSame(
            "<{$expectedTagName}>{$separator}",
            Html::begin($tag),
            "Html begin '<{$expectedTagName}>' block tag should match expected output.",
        );
    }

    #[DataProviderExternal(ListsProvider::class, 'listTags')]
    public function testRenderBeginWithListTag(BackedEnum $tag, string $expectedTagName): void
    {
        self::assertSame(
            "<{$expectedTagName}>\n",
            Html::begin($tag),
            "Html begin '<{$expectedTagName}>' list tag should match expected output.",
        );
    }

    #[DataProviderExternal(RootProvider::class, 'rootTags')]
    public function testRenderBeginWithRootTag(BackedEnum $tag, string $expectedTagName): void
    {
        self::assertSame(
            "<{$expectedTagName}>\n",
            Html::begin($tag),
            "Html begin '<{$expectedTagName}>' root tag should match expected output.",
        );
    }

    #[DataProviderExternal(TableProvider::class, 'tableTags')]
    public function testRenderBeginWithTableTag(BackedEnum $tag, string $expectedTagName): void
    {
        self::assertSame(
            "<{$expectedTagName}>\n",
            Html::begin($tag),
            "Html begin '<{$expectedTagName}>' table tag should match expected output.",
        );
    }

    public function testRenderElementEncodesContentByDefault(): void
    {
        self::assertSame(
            <<<HTML
            <div>
            Tea &amp; &lt;coffee&gt;
            </div>
            HTML,
            Html::element(Block::DIV, 'Tea & <coffee>'),
            'Content must be encoded when the caller does not pass the encode argument.',
        );
    }

    public function testRenderElementWithAriaAttributes(): void
    {
        $content = 'Accessible content';
        $attributes = [
            'aria-label' => 'Main navigation',
            'aria-hidden' => 'false',
            'aria-describedby' => 'description-id',
        ];

        self::assertSame(
            <<<HTML
            <div aria-label="Main navigation" aria-hidden="false" aria-describedby="description-id">
            Accessible content
            </div>
            HTML,
            Html::element(Block::DIV, $content, $attributes, encode: false),
            "Html element '<div>' with ARIA attributes should match expected output.",
        );
    }

    public function testRenderElementWithAttributeValuesContainingNewlines(): void
    {
        $content = 'content';
        $attributes = [
            'title' => "Line 1\nLine 2\nLine 3",
            'data-info' => "First\r\nSecond",
        ];

        $result = Html::element(Block::DIV, $content, $attributes, encode: false);

        self::assertStringContainsString(
            'title="Line 1',
            $result,
            "Html element '<div>' with newlines in attribute values should contain title attribute.",
        );
        self::assertStringContainsString(
            'data-info="First',
            $result,
            "Html element '<div>' with newlines in attribute values should contain data-info attribute.",
        );
    }

    public function testRenderElementWithAttributeValuesContainingTabs(): void
    {
        $content = 'content';
        $attributes = [
            'title' => "Text\twith\ttabs",
            'data-info' => "\tLeading tab",
        ];

        $result = Html::element(Block::DIV, $content, $attributes, encode: false);

        self::assertStringContainsString(
            'title="Text',
            $result,
            "Html element '<div>' with tabs in attribute values should contain title attribute.",
        );
        self::assertStringContainsString(
            'data-info="',
            $result,
            "Html element '<div>' with tabs in attribute values should contain data-info attribute.",
        );
    }

    public function testRenderElementWithBlockTag(): void
    {
        $content = '<span>Test Content</span>';
        $attributes = ['class' => 'test-class'];

        self::assertSame(
            <<<HTML
            <div class="test-class">
            <span>Test Content</span>
            </div>
            HTML,
            Html::element(Block::DIV, $content, $attributes, encode: false),
            "Html element '<div>' with content and attributes should match expected output.",
        );

        self::assertSame(
            <<<HTML
            <div class="test-class">
            &lt;span&gt;Test Content&lt;/span&gt;
            </div>
            HTML,
            Html::element(Block::DIV, $content, $attributes, true),
            "Html element '<div>' with encoded content and attributes should match expected output.",
        );
    }

    public function testRenderElementWithBlockTagEmptyContent(): void
    {
        $attributes = ['class' => 'empty-content'];

        self::assertSame(
            <<<HTML
            <div class="empty-content">
            </div>
            HTML,
            Html::element(Block::DIV, '', $attributes, encode: false),
            "Html element '<div>' with empty content and attributes should match expected output.",
        );
    }

    public function testRenderElementWithBooleanAttributes(): void
    {
        $content = 'Button text';
        $attributes = [
            'disabled' => true,
            'readonly' => false,
            'checked' => true,
        ];

        $result = Html::element(Inline::BUTTON, $content, $attributes, encode: false);

        self::assertStringContainsString(
            'disabled',
            $result,
            "Html element '<button>' should contain disabled attribute when value is true.",
        );
        self::assertStringContainsString(
            'checked',
            $result,
            "Html element '<button>' should contain checked attribute when value is true.",
        );
        self::assertStringNotContainsString(
            'readonly',
            $result,
            "Html element '<button>' should not contain readonly attribute when value is false.",
        );
    }

    public function testRenderElementWithComplexAttributeStructures(): void
    {
        $content = 'content';
        $attributes = [
            'class' => [
                'class-1',
                'class-2',
            ],
            'data' => [
                'id' => '123',
                'name' => 'test',
            ],
        ];

        self::assertSame(
            <<<HTML
            <div class="class-1 class-2" data-id="123" data-name="test">
            content
            </div>
            HTML,
            Html::element(Block::DIV, $content, $attributes, encode: false),
            "Html element '<div>' with complex attribute structures should match expected output.",
        );
    }

    public function testRenderElementWithEmptyAttributesArray(): void
    {
        $content = 'content';

        self::assertSame(
            <<<HTML
            <div>
            content
            </div>
            HTML,
            Html::element(Block::DIV, $content, [], encode: false),
            "Html element '<div>' with content and empty attributes array should match expected output.",
        );
    }

    public function testRenderElementWithEmptyStringAttributeValue(): void
    {
        self::assertSame(
            <<<HTML
            <div lang="">
            content
            </div>
            HTML,
            Html::element(
                Block::DIV,
                'content',
                [
                    'class' => '',
                    'data-note' => '',
                    'dir' => null,
                    'lang' => '',
                    'style' => '',
                    'title' => '',
                ],
                encode: false,
            ),
            'Empty value must render only where it has a meaning.',
        );
    }

    public function testRenderElementWithInlineTag(): void
    {
        $content = '<mark>inline</mark>';
        $attributes = ['id' => 'inline'];

        self::assertSame(
            <<<HTML
            <span id="inline"><mark>inline</mark></span>
            HTML,
            Html::inline(Inline::SPAN, $content, $attributes, encode: false),
            "Html element '<span>' with content and attributes should match expected output.",
        );

        self::assertSame(
            <<<HTML
            <span id="inline">&lt;mark&gt;inline&lt;/mark&gt;</span>
            HTML,
            Html::inline(Inline::SPAN, $content, $attributes, true),
            "Html element '<span>' with encoded content and attributes should match expected output.",
        );
    }

    public function testRenderElementWithLargeAttributeValue(): void
    {
        $content = 'content';
        $largeValue = str_repeat('A', 10000);
        $attributes = [
            'data-large' => $largeValue,
        ];

        $expected = <<<HTML
        <div data-large="{$largeValue}">
        content
        </div>
        HTML;

        self::assertSame(
            $expected,
            Html::element(Block::DIV, $content, $attributes, encode: false),
            "Html element '<div>' with large attribute value should match expected output.",
        );
    }

    public function testRenderElementWithNullAttributeValue(): void
    {
        $content = 'content';
        $attributes = [
            'id' => null,
            'class' => 'test-class',
        ];

        self::assertSame(
            <<<HTML
            <div class="test-class">
            content
            </div>
            HTML,
            Html::element(Block::DIV, $content, $attributes, encode: false),
            "Html element '<div>' with null attribute value should match expected output.",
        );
    }

    public function testRenderElementWithSpecialCharactersInAttributes(): void
    {
        $content = 'content';
        $attributes = [
            'title' => 'Test "quoted" value',
            'data-info' => 'Value with & ampersand',
        ];

        self::assertSame(
            <<<HTML
            <div title="Test &quot;quoted&quot; value" data-info="Value with &amp; ampersand">
            content
            </div>
            HTML,
            Html::element(Block::DIV, $content, $attributes, encode: false),
            "Html element '<div>' with special characters in attributes should match expected output.",
        );
    }

    public function testRenderElementWithVoidTag(): void
    {
        $attributes = [
            'class' => ['void'],
            'data' => ['role' => 'presentation'],
        ];

        self::assertSame(
            <<<HTML
            <img class="void" data-role="presentation">
            HTML,
            Html::void(Voids::IMG, $attributes),
            "Html element '<img>' void tag with attributes should match expected output.",
        );
    }

    #[DataProviderExternal(BlockProvider::class, 'blockTags')]
    public function testRenderEndWithBlockTag(BackedEnum $tag, string $expectedTagName): void
    {
        $separator = $tag === Block::PRE || $tag === Block::TEXT_AREA ? '' : "\n";

        self::assertSame(
            "{$separator}</{$expectedTagName}>",
            Html::end($tag),
            "Html end '</{$expectedTagName}>' block tag should match expected output.",
        );
    }

    #[DataProviderExternal(ListsProvider::class, 'listTags')]
    public function testRenderEndWithListTag(BackedEnum $tag, string $expectedTagName): void
    {
        self::assertSame(
            "\n</{$expectedTagName}>",
            Html::end($tag),
            "Html end '</{$expectedTagName}>' list tag should match expected output.",
        );
    }

    #[DataProviderExternal(RootProvider::class, 'rootTags')]
    public function testRenderEndWithRootTag(BackedEnum $tag, string $expectedTagName): void
    {
        self::assertSame(
            "\n</{$expectedTagName}>",
            Html::end($tag),
            "Html end '</{$expectedTagName}>' root tag should match expected output.",
        );
    }

    #[DataProviderExternal(TableProvider::class, 'tableTags')]
    public function testRenderEndWithTableTag(BackedEnum $tag, string $expectedTagName): void
    {
        self::assertSame(
            "\n</{$expectedTagName}>",
            Html::end($tag),
            "Html end '</{$expectedTagName}>' table tag should match expected output.",
        );
    }

    #[DataProviderExternal(InlineProvider::class, 'inlineTags')]
    public function testRenderInline(BackedEnum $tag, string $expectedTagName): void
    {
        $content = '<mark>inline</mark>';
        $attributes = ['id' => 'inline'];

        self::assertSame(
            "<{$expectedTagName} id=\"inline\">{$content}</{$expectedTagName}>",
            Html::inline($tag, $content, $attributes, encode: false),
            "Html inline '<{$expectedTagName}>' tag without encoding should match expected output.",
        );
        self::assertSame(
            "<{$expectedTagName} id=\"inline\">&lt;mark&gt;inline&lt;/mark&gt;</{$expectedTagName}>",
            Html::inline($tag, $content, $attributes, true),
            "Html inline '<{$expectedTagName}>' tag with encoding should match expected output.",
        );
    }

    public function testRenderInlineEncodesContentByDefault(): void
    {
        self::assertSame(
            '<span>Tea &amp; &lt;coffee&gt;</span>',
            Html::inline(Inline::SPAN, 'Tea & <coffee>'),
            'Content must be encoded when the caller does not pass the encode argument.',
        );
    }

    public function testRenderPreWithEncodedLeadingCr(): void
    {
        self::assertSame(
            "<pre title=\"A &amp; B\">\n\r&lt;b&gt; &amp;amp;\r</pre>",
            Html::element(Block::PRE, "\r<b> &amp;\r", ['title' => 'A & B'], true),
            'Encoded pre content must retain CR bytes and receive a protective LF.',
        );
    }

    public function testRenderTextareaWithEncodedLeadingCrLf(): void
    {
        self::assertSame(
            "<textarea title=\"A &amp; B\">\n\r\n&lt;/textarea&gt; &amp;amp;\r\n</textarea>",
            Html::element(Block::TEXT_AREA, "\r\n</textarea> &amp;\r\n", ['title' => 'A & B'], true),
            'Encoded textarea content must retain CRLF bytes and receive a protective LF.',
        );
    }

    #[DataProviderExternal(VoidProvider::class, 'voidTags')]
    public function testRenderVoid(BackedEnum $tag, string $expectedTagName): void
    {
        $attributes = [
            'class' => ['void'],
            'data' => ['role' => 'presentation'],
        ];

        self::assertSame(
            "<{$expectedTagName} class=\"void\" data-role=\"presentation\">",
            Html::void($tag, $attributes),
            "Html void '<{$expectedTagName}>' tag should match expected output.",
        );
    }

    public function testRenderVoidTagWithBooleanAttributes(): void
    {
        $attributes = [
            'disabled' => true,
            'readonly' => false,
            'required' => true,
        ];

        $result = Html::void(Voids::INPUT, $attributes);

        self::assertStringContainsString(
            'disabled',
            $result,
            "Html void '<input>' tag should contain disabled attribute when value is true.",
        );
        self::assertStringContainsString(
            'required',
            $result,
            "Html void '<input>' tag should contain required attribute when value is true.",
        );
        self::assertStringNotContainsString(
            'readonly',
            $result,
            "Html void '<input>' tag should not contain readonly attribute when value is false.",
        );
    }

    /**
     * @phpstan-param Closure(): string $call
     */
    #[DataProviderExternal(VoidProvider::class, 'rejectedCalls')]
    public function testThrowInvalidArgumentExceptionForVoidElementWithContentOrClosingTag(
        Closure $call,
        string $name,
    ): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VOID_ELEMENT_HAS_NO_CONTENT->getMessage($name),
        );

        $call();
    }

    #[DataProviderExternal(VoidProvider::class, 'containerTags')]
    public function testThrowInvalidArgumentExceptionWhenElementWithClosingTagIsRenderedAsVoid(BackedEnum $tag): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ELEMENT_IS_NOT_VOID->getMessage($tag->value),
        );

        Html::void($tag);
    }
}
