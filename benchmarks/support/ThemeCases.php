<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support;

use uiawesome\html\core\base\BaseTag;
use uiawesome\html\core\benchmarks\support\stub\{
    A,
    Alert,
    Div,
    Input,
    InputText,
    Part,
    Span,
    Theme as BenchTheme,
};
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Block, Lists, Table as TableTag};
use uiawesome\html\core\Markup;
use uiawesome\theme\Theme;
use UnitEnum;

/**
 * Cases of themes: applying, composing and rendering their attributes.
 *
 * A method named after a case lists distinct inputs with the exact output each one must return, and the other methods
 * make one call for each input. {@see Corpus} for the name, the runner and the repetitions of each case.
 */
final class ThemeCases
{
    /**
     * Applies the answers of a theme for the parts of prebuilt elements and renders them.
     *
     * @param list<mixed> $batch Inputs of `theme-apply` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    public static function applyThemes(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{BaseTag, Theme, list<UnitEnum>} $item
             */
            [$element, $theme, $parts] = $item;

            $results[] = $element
                ->theme($theme, ...$parts)
                ->render();
        }

        return $results;
    }

    /**
     * Composes a theme from two packs, overrides a part of it and reads the attributes of two parts.
     *
     * @param list<mixed> $batch Inputs of `theme-compose` cases.
     *
     * @return list<array{mixed[], mixed[]}> Attributes of the overridden part and of another one, for each call.
     */
    public static function composeThemes(array $batch): array
    {
        $results = [];

        foreach ($batch as $answer) {
            /**
             * @var string $answer
             */
            $theme = Theme::compose(Theme::compose(), BenchTheme::create())->with(Part::TABLE, $answer);

            $results[] = [
                $theme->attributes(Part::TABLE),
                $theme->attributes(Part::TABLE_STRIPED),
            ];
        }

        return $results;
    }

    /**
     * Renders markup whose attributes combine the answers of a theme with those of the caller.
     *
     * @param list<mixed> $batch Inputs of `theme-attributes` cases.
     *
     * @return list<string> Rendered markup of each call.
     */
    public static function renderThemedMarkup(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{Theme, Block|TableTag, string, list<UnitEnum>|UnitEnum, mixed[]} $item
             */
            [$theme, $tag, $content, $parts, $attributes] = $item;

            $results[] = Html::element($tag, $content, $theme->attributes($parts, $attributes), encode: false);
        }

        return $results;
    }

    /**
     * Pairs of prebuilt elements, a theme and their parts, answered with classes, attributes and recipes, or not at
     * all.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function themeApply(): array
    {
        $theme = BenchTheme::create();

        return [
            [
                [
                    Span::tag()->content('New'),
                    $theme,
                    [Part::BADGE_PRIMARY, Part::BADGE_PILL],
                ],
                '<span class="badge text-bg-primary rounded-pill">New</span>',
            ],
            [
                [
                    Alert::tag()->content('Low disk space.'),
                    $theme,
                    [Part::ALERT_WARNING, Part::ALERT_DISMISSIBLE],
                ],
                <<<HTML
                <div class="alert alert-warning alert-dismissible" role="alert">
                Low disk space.
                <button class="btn-close" type="button" aria-label="Close"></button>
                </div>
                HTML,
            ],
            [
                [
                    A::tag()
                        ->href('/checkout')
                        ->content('Checkout'),
                    $theme,
                    [Part::BUTTON_SUCCESS, Part::BUTTON_LARGE, Part::BUTTON_ACTIVE],
                ],
                '<a class="btn btn-success btn-lg active" href="/checkout" role="button" aria-pressed="true">Checkout</a>',
            ],
            [
                [
                    InputText::tag()
                        ->id('email')
                        ->name('email')
                        ->prefix('Email'),
                    $theme,
                    [Part::CONTROL_TEXT, Part::CONTROL_SMALL, Part::CONTROL_INVALID],
                ],
                <<<HTML
                <label class="form-label">Email</label>
                <input class="form-control form-control-sm is-invalid" id="email" name="email" type="text" aria-invalid="true">
                HTML,
            ],
            [
                [
                    Span::tag()->content('9'),
                    $theme,
                    [Part::BADGE_SECONDARY],
                ],
                '<span class="badge text-bg-secondary">9</span>',
            ],
            [
                [
                    Div::tag()->content('Plain'),
                    $theme,
                    [Part::CARD],
                ],
                <<<HTML
                <div>
                Plain
                </div>
                HTML,
            ],
        ];
    }

    /**
     * Pairs of parts and attributes of a caller, rendered with the `Html` renderer as templates and widgets do.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function themeAttributes(): array
    {
        $theme = BenchTheme::create();

        return [
            [
                [
                    $theme,
                    TableTag::TD,
                    '1,024.00',
                    Part::TABLE_CELL_NUMERIC,
                    [],
                ],
                <<<HTML
                <td class="text-end">
                1,024.00
                </td>
                HTML,
            ],
            [
                [
                    $theme,
                    TableTag::TD,
                    'Ada',
                    Part::CARD,
                    [],
                ],
                <<<HTML
                <td>
                Ada
                </td>
                HTML,
            ],
            [
                [
                    $theme,
                    Block::DIV,
                    'Export',
                    Part::TOOLBAR,
                    ['data-grid-toolbar' => 'users'],
                ],
                <<<HTML
                <div class="d-flex gap-2" role="toolbar" data-grid-toolbar="users">
                Export
                </div>
                HTML,
            ],
            [
                [
                    $theme,
                    TableTag::TABLE,
                    '<tr></tr>',
                    [Part::TABLE, Part::TABLE_STRIPED],
                    [
                        'id' => 'users',
                        'class' => 'mb-0',
                    ],
                ],
                <<<HTML
                <table class="table align-middle table-striped mb-0" id="users">
                <tr></tr>
                </table>
                HTML,
            ],
        ];
    }

    /**
     * Pairs of classes with which an application overrides a part of a composed theme, and the resulting attributes.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function themeCompose(): array
    {
        return [
            [
                'table table-sm',
                [
                    ['class' => 'table table-sm'],
                    ['class' => 'table-striped'],
                ],
            ],
            [
                '',
                [
                    [],
                    ['class' => 'table-striped'],
                ],
            ],
        ];
    }
}
