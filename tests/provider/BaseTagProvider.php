<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider;

use Closure;
use uiawesome\html\core\interop\Inline;
use uiawesome\html\core\tests\support\stub\{Part, TagInline};
use uiawesome\theme\{Recipe, Theme};

/**
 * Data provider for {@see \uiawesome\html\core\tests\base\BaseTagTest} test cases.
 *
 * Provides the settings that a caller can make on a tag with a theme, and the markup that they must give in any order.
 */
final class BaseTagProvider
{
    /**
     * @phpstan-return array<string, array{Part, Closure(TagInline): TagInline, string}>
     */
    public static function settings(): array
    {
        $caret = "\n<em class=\"caret\" title=\"Theme\">caret</em>";

        return [
            'attribute' => [
                Part::TABLE,
                static fn(TagInline $tag): TagInline => $tag->title('Own'),
                '<span class="theme" title="Own" aria-label="theme"></span>',
            ],
            'attribute left empty' => [
                Part::TABLE,
                static fn(TagInline $tag): TagInline => $tag->title(''),
                '<span class="theme" aria-label="theme"></span>',
            ],
            'attribute removed' => [
                Part::TABLE,
                static fn(TagInline $tag): TagInline => $tag->title(null),
                '<span class="theme" aria-label="theme"></span>',
            ],
            'attribute removed and set again' => [
                Part::TABLE,
                static fn(TagInline $tag): TagInline => $tag->title(null)->title('Own'),
                '<span class="theme" title="Own" aria-label="theme"></span>',
            ],
            'attribute removed by name' => [
                Part::TABLE,
                static fn(TagInline $tag): TagInline => $tag->removeAttribute('title'),
                '<span class="theme" aria-label="theme"></span>',
            ],
            'attributes left empty in a group' => [
                Part::TABLE,
                static fn(TagInline $tag): TagInline => $tag->attributes(['aria' => ['label' => ''], 'class' => '']),
                '<span class="theme" title="Theme"></span>',
            ],
            'attributes removed in a group' => [
                Part::TABLE,
                static fn(TagInline $tag): TagInline => $tag->attributes(['aria' => ['label' => null], 'title' => null]),
                '<span class="theme"></span>',
            ],
            'attributes removed in a group by name' => [
                Part::TABLE,
                static fn(TagInline $tag): TagInline => $tag->addAttribute('aria', ['label' => null]),
                '<span class="theme" title="Theme"></span>',
            ],
            'attributes removed with a prefix' => [
                Part::TABLE,
                static fn(TagInline $tag): TagInline => $tag->ariaAttributes(['label' => null]),
                '<span class="theme" title="Theme"></span>',
            ],
            'attributes replaced' => [
                Part::TABLE,
                static fn(TagInline $tag): TagInline => $tag->id('own')->replaceAttributes(['title' => 'Own']),
                '<span class="theme" title="Own" aria-label="theme"></span>',
            ],
            'attributes with a class' => [
                Part::TABLE,
                static fn(TagInline $tag): TagInline => $tag->attributes(['class' => 'own']),
                '<span class="theme own" title="Theme" aria-label="theme"></span>',
            ],
            'class' => [
                Part::TABLE,
                static fn(TagInline $tag): TagInline => $tag->class('own'),
                '<span class="theme own" title="Theme" aria-label="theme"></span>',
            ],
            'class of the caller only' => [
                Part::TABLE,
                static fn(TagInline $tag): TagInline => $tag->class('own', true),
                '<span class="own" title="Theme" aria-label="theme"></span>',
            ],
            'class removed' => [
                Part::TABLE,
                static fn(TagInline $tag): TagInline => $tag->class(null),
                '<span title="Theme" aria-label="theme"></span>',
            ],
            'nothing' => [
                Part::DROPDOWN,
                static fn(TagInline $tag): TagInline => $tag,
                "<span class=\"recipe inner\" title=\"Recipe\" lang=\"en\"></span>{$caret}",
            ],
            'recipe attribute' => [
                Part::DROPDOWN,
                static fn(TagInline $tag): TagInline => $tag->class('own')->title('Own'),
                "<span class=\"recipe own inner\" title=\"Own\" lang=\"en\"></span>{$caret}",
            ],
            'recipe attribute left empty' => [
                Part::DROPDOWN,
                static fn(TagInline $tag): TagInline => $tag->lang('')->title(''),
                "<span class=\"recipe inner\" lang=\"\"></span>{$caret}",
            ],
            'recipe attribute removed' => [
                Part::DROPDOWN,
                static fn(TagInline $tag): TagInline => $tag->attributes(['class' => null, 'lang' => null, 'title' => null]),
                "<span></span>{$caret}",
            ],
            'recipe setting' => [
                Part::DROPDOWN,
                static fn(TagInline $tag): TagInline => $tag->suffix('own'),
                "<span class=\"recipe inner\" title=\"Recipe\" lang=\"en\"></span>\n<em class=\"caret\" title=\"Theme\">own</em>",
            ],
            'recipe setting with attributes' => [
                Part::DROPDOWN,
                static fn(TagInline $tag): TagInline => $tag->suffixAttributes(['class' => 'own', 'title' => 'Own']),
                "<span class=\"recipe inner\" title=\"Recipe\" lang=\"en\"></span>\n<em class=\"own caret\" title=\"Own\">caret</em>",
            ],
        ];
    }

    /**
     * Creates a theme with attributes for the part `TABLE` and a recipe for the part `DROPDOWN`.
     *
     * @return Theme Theme for the settings.
     */
    public static function theme(): Theme
    {
        return Theme::compose()
            ->with(Part::TABLE, ['aria-label' => 'theme', 'class' => 'theme', 'title' => 'Theme'])
            ->with(
                Part::DROPDOWN,
                new Recipe(
                    TagInline::class,
                    ['class' => 'recipe', 'title' => 'Answer'],
                    static fn(TagInline $tag): TagInline => $tag
                        ->class('inner')
                        ->lang('en')
                        ->title('Recipe')
                        ->suffix('caret')
                        ->suffixClass('caret')
                        ->suffixSetAttribute('title', 'Theme')
                        ->suffixTag(Inline::EM),
                ),
            );
    }
}
