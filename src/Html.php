<?php

declare(strict_types=1);

namespace uiawesome\html\core;

use BackedEnum;
use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\contracts\RenderableInterface;
use uiawesome\html\core\exception\Message;
use uiawesome\html\core\interop\{Block, MetadataVoid, Voids};
use uiawesome\html\helper\{Attributes, Encode, Enum};
use UnitEnum;

use function array_filter;
use function implode;
use function str_starts_with;

/**
 * Renders HTML elements from a tag enum, content and attributes.
 *
 * Void elements, such as `<img>`, have no content and no closing tag. Only {@see Html::void()} accepts them, and it
 * accepts nothing else, whatever enum names the tag.
 *
 * @see https://developer.mozilla.org/en-US/docs/Glossary/Block-level_content
 * @see https://developer.mozilla.org/en-US/docs/Glossary/Inline-level_content
 * @see https://developer.mozilla.org/en-US/docs/Glossary/Void_element
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements#main_root
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements#table_content
 */
final class Html
{
    /**
     * Names of the void elements, as {@see Voids} and {@see MetadataVoid} declare them.
     *
     * The list is repeated as array keys because every rendered element looks its name up.
     *
     * @see https://html.spec.whatwg.org/multipage/syntax.html#void-elements
     */
    private const array VOID_ELEMENTS = [
        'area' => true,
        'base' => true,
        'br' => true,
        'col' => true,
        'embed' => true,
        'hr' => true,
        'img' => true,
        'input' => true,
        'link' => true,
        'meta' => true,
        'param' => true,
        'source' => true,
        'track' => true,
        'wbr' => true,
    ];

    /**
     * Returns the opening tag for a block element.
     *
     * @param BackedEnum $tag Tag enumeration instance.
     * @param array $attributes Associative array of HTML attributes.
     *
     * @throws InvalidArgumentException if the tag is a void element.
     *
     * @return string Rendered opening tag string with attributes.
     *
     * The `pre` and `textarea` opening tags do not add a newline. Callers must supply a protective LF before streamed
     * content starting with LF or CR (including CRLF); the opening tag cannot inspect future content.
     *
     * {@see \uiawesome\html\core\interop\Block} for valid block-level tags.
     * {@see \uiawesome\html\core\interop\Lists} for valid list-level tags.
     * {@see \uiawesome\html\core\interop\Root} for valid root-level tags.
     * {@see \uiawesome\html\core\interop\Table} for valid table-level tags.
     *
     * @phpstan-param mixed[] $attributes
     */
    public static function begin(BackedEnum $tag, array $attributes = []): string
    {
        self::rejectVoid($tag);

        $renderAttributes = Attributes::render($attributes);

        if ($tag === Block::PRE || $tag === Block::TEXT_AREA) {
            return "<{$tag->value}{$renderAttributes}>";
        }

        return "<{$tag->value}{$renderAttributes}>\n";
    }

    /**
     * Returns the markup of a content value, as every element and component does.
     *
     * An element, a component or a {@see Markup} renders its own markup. Anything else is text, which is encoded.
     *
     * @param string|Stringable|UnitEnum $value Content value. A backed enum gives its value and a pure one its name.
     *
     * @return string Markup.
     */
    public static function content(string|Stringable|UnitEnum $value): string
    {
        return $value instanceof RenderableInterface
            ? $value->render()
            : Encode::content(Enum::normalizeStringValue($value));
    }

    /**
     * Returns a complete HTML element `string`.
     *
     * @param BackedEnum $tag Tag enumeration instance.
     * @param string $content Content to be rendered inside the tag.
     * @param array $attributes Associative array of HTML attributes.
     * @param bool $encode Whether to encode the content as text. Pass `false` only for trusted markup, such as the
     * output of another element.
     *
     * @throws InvalidArgumentException if the tag is a void element.
     *
     * @return string Rendered HTML element string.
     *
     * The `pre` and `textarea` elements do not receive presentation newlines around nonempty content. A protective
     * LF is added only when their content starts with LF or CR (including CRLF). HTML normalizes CR/CRLF to LF
     * before ignoring the first newline; the supplied content bytes are not normalized here.
     *
     * {@see \uiawesome\html\core\interop\Block} for valid block-level tags.
     * {@see \uiawesome\html\core\interop\Inline} for valid inline-level tags.
     * {@see \uiawesome\html\core\interop\Lists} for valid list-level tags.
     * {@see \uiawesome\html\core\interop\Root} for valid root-level tags.
     * {@see \uiawesome\html\core\interop\Table} for valid table-level tags.
     *
     * @phpstan-param mixed[] $attributes
     */
    public static function element(
        BackedEnum $tag,
        string $content,
        array $attributes = [],
        bool $encode = true,
    ): string {
        self::rejectVoid($tag);

        if ($encode) {
            $content = Encode::content($content);
        }

        $renderAttributes = Attributes::render($attributes);

        if ($content === '') {
            return "<{$tag->value}{$renderAttributes}>\n</{$tag->value}>";
        }

        if ($tag === Block::PRE || $tag === Block::TEXT_AREA) {
            $leadingNewline = str_starts_with($content, "\n") || str_starts_with($content, "\r") ? "\n" : '';

            return "<{$tag->value}{$renderAttributes}>{$leadingNewline}{$content}</{$tag->value}>";
        }

        return "<{$tag->value}{$renderAttributes}>\n{$content}\n</{$tag->value}>";
    }

    /**
     * Returns the closing tag for a block element.
     *
     * @param BackedEnum $tag Tag enumeration instance.
     *
     * @throws InvalidArgumentException if the tag is a void element.
     *
     * @return string Rendered closing tag string.
     *
     * No presentation newline is added before `pre` or `textarea` closing tags, so streamed content stays intact.
     *
     * {@see \uiawesome\html\core\interop\Block} for valid block-level tags.
     * {@see \uiawesome\html\core\interop\Lists} for valid list-level tags.
     * {@see \uiawesome\html\core\interop\Root} for valid root-level tags.
     * {@see \uiawesome\html\core\interop\Table} for valid table-level tags.
     */
    public static function end(BackedEnum $tag): string
    {
        self::rejectVoid($tag);

        if ($tag === Block::PRE || $tag === Block::TEXT_AREA) {
            return "</{$tag->value}>";
        }

        return "\n</{$tag->value}>";
    }

    /**
     * Returns an inline HTML element `string`.
     *
     * @param BackedEnum $tag Inline tag enumeration instance.
     * @param string $content Content to be rendered inside the tag.
     * @param array $attributes Associative array of HTML attributes.
     * @param bool $encode Whether to encode the content as text. Pass `false` only for trusted markup, such as the
     * output of another element.
     *
     * @throws InvalidArgumentException if the tag is a void element.
     *
     * @return string Rendered inline HTML element string.
     *
     * {@see \uiawesome\html\core\interop\Inline} for valid inline-level tags.
     *
     * @phpstan-param mixed[] $attributes
     */
    public static function inline(
        BackedEnum $tag,
        string $content,
        array $attributes = [],
        bool $encode = true,
    ): string {
        self::rejectVoid($tag);

        if ($encode) {
            $content = Encode::content($content);
        }

        $renderAttributes = Attributes::render($attributes);

        return "<{$tag->value}{$renderAttributes}>{$content}</{$tag->value}>";
    }

    /**
     * Indicates whether a tag names a void element, which has no content and no closing tag.
     *
     * @param BackedEnum $tag Tag enumeration instance.
     *
     * @return bool `true` for the tag name of a void element, whatever enum declares it.
     */
    public static function isVoid(BackedEnum $tag): bool
    {
        return isset(self::VOID_ELEMENTS[$tag->value]);
    }

    /**
     * Joins blocks of markup, each on its own line, without the empty ones.
     *
     * @param string ...$blocks Blocks of markup.
     *
     * @return string Joined markup.
     */
    public static function lines(string ...$blocks): string
    {
        return implode("\n", array_filter($blocks, static fn(string $block): bool => $block !== ''));
    }

    /**
     * Returns a void HTML element `string`.
     *
     * @param BackedEnum $tag Void tag enumeration instance.
     * @param array $attributes Associative array of HTML attributes.
     *
     * @throws InvalidArgumentException if the tag is not a void element.
     *
     * @return string Rendered void HTML element string.
     *
     * {@see \uiawesome\html\core\interop\Voids} for valid void-level tags.
     *
     * @phpstan-param mixed[] $attributes
     */
    public static function void(BackedEnum $tag, array $attributes = []): string
    {
        if (self::isVoid($tag) === false) {
            throw new InvalidArgumentException(
                Message::ELEMENT_IS_NOT_VOID->getMessage($tag->value),
            );
        }

        $renderAttributes = Attributes::render($attributes);

        return "<{$tag->value}{$renderAttributes}>";
    }

    /**
     * Rejects a void element where content or a closing tag would be written.
     *
     * @throws InvalidArgumentException if the tag is a void element.
     */
    private static function rejectVoid(BackedEnum $tag): void
    {
        if (isset(self::VOID_ELEMENTS[$tag->value])) {
            throw new InvalidArgumentException(
                Message::VOID_ELEMENT_HAS_NO_CONTENT->getMessage($tag->value),
            );
        }
    }
}
