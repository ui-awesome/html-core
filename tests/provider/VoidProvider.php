<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider;

use BackedEnum;
use Closure;
use PHPForge\Support\EnumDataProvider;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Block, Inline, MetadataBlock, MetadataVoid, Voids};
use uiawesome\html\core\tests\support\stub\{CustomTag, NumericTag};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\HtmlTest} test cases.
 */
final class VoidProvider
{
    /**
     * Tags of elements that need a closing tag.
     *
     * @phpstan-return array<string, array{BackedEnum}>
     */
    public static function containerTags(): array
    {
        return [
            'block' => [Block::DIV],
            'custom element' => [CustomTag::WIDGET],
            'inline' => [Inline::SPAN],
            'integer-backed enum' => [NumericTag::ONE],
            'metadata' => [MetadataBlock::SCRIPT],
        ];
    }

    /**
     * Calls that write content or a closing tag, with every kind of void tag.
     *
     * @phpstan-return iterable<string, array{Closure(): string, string}>
     */
    public static function rejectedCalls(): iterable
    {
        foreach ([Voids::BR, MetadataVoid::LINK, CustomTag::IMAGE] as $tag) {
            yield "begin {$tag->value}" => [static fn(): string => Html::begin($tag), $tag->value];

            yield "element {$tag->value}" => [static fn(): string => Html::element($tag, 'content', encode: false), $tag->value];

            yield "element {$tag->value} without content" => [
                static fn(): string => Html::element($tag, '', encode: false),
                $tag->value,
            ];

            yield "end {$tag->value}" => [static fn(): string => Html::end($tag), $tag->value];

            yield "inline {$tag->value}" => [static fn(): string => Html::inline($tag, '', encode: false), $tag->value];
        }
    }

    /**
     * @phpstan-return array<string, array{UnitEnum, string}>
     */
    public static function voidTags(): array
    {
        return [
            ...EnumDataProvider::tagCases(Voids::class, 'void'),
            ...EnumDataProvider::tagCases(MetadataVoid::class, 'metadata void'),
            'custom enum' => [CustomTag::IMAGE, 'img'],
        ];
    }
}
