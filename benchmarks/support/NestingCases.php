<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support;

use uiawesome\html\core\benchmarks\support\stub\{
    A,
    Alert,
    Container,
    Div,
    Img,
    Input,
    Li,
    P,
    Span,
    Table,
    Td,
    Tr,
    Ul,
};
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Block, Lists};
use uiawesome\html\core\Markup;

use function array_reverse;
use function implode;

/**
 * Cases of `begin()` and `end()`, nested elements and deep trees.
 *
 * A method named after a case lists distinct inputs with the exact output each one must return, and the other methods
 * make one call for each input. {@see Corpus} for the name, the runner and the repetitions of each case.
 */
final class NestingCases
{
    /**
     * Pairs of prebuilt block elements and their content, rendered with begin/end, one of them with custom hooks.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function beginEnd(): array
    {
        $button = '<button class="btn-close" type="button" aria-label="Close"></button>';

        return [
            [
                [
                    Div::tag()->class('container'),
                    'Content',
                ],
                <<<HTML
                <div class="container">
                Content
                </div>
                HTML,
            ],
            [
                [
                    Ul::tag()->class('nav'),
                    '<li>Home</li>',
                ],
                <<<HTML
                <ul class="nav">
                <li>Home</li>
                </ul>
                HTML,
            ],
            [
                [
                    Table::tag()->class('table'),
                    '<tr><td>1</td></tr>',
                ],
                <<<HTML
                <table class="table">
                <tr><td>1</td></tr>
                </table>
                HTML,
            ],
            [
                [
                    Alert::tag()
                        ->class('alert alert-info')
                        ->dismissible(true),
                    'Saved.',
                ],
                <<<HTML
                <div class="alert alert-info">
                Saved.
                {$button}
                </div>
                HTML,
            ],
            [
                [
                    Li::tag()->class('list-group-item'),
                    'Item',
                ],
                <<<HTML
                <li class="list-group-item">
                Item
                </li>
                HTML,
            ],
            [
                [
                    Container::tag()->id('main'),
                    '<p>Main</p>',
                ],
                <<<HTML
                <div class="container" id="main">
                <p>Main</p>
                </div>
                HTML,
            ],
        ];
    }

    /**
     * Pairs of prebuilt block elements nested five, four and three levels deep with begin/end, one of them with custom
     * hooks.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function beginEndNested(): array
    {
        $button = '<button class="btn-close" type="button" aria-label="Close"></button>';

        return [
            [
                [
                    [
                        Div::tag()->class('container'),
                        Div::tag()->class('row'),
                        Div::tag()->class('col-md-6'),
                        Div::tag()->class('card'),
                        Div::tag()->class('card-body'),
                    ],
                    'Body',
                ],
                <<<HTML
                <div class="container">
                <div class="row">
                <div class="col-md-6">
                <div class="card">
                <div class="card-body">
                Body
                </div>
                </div>
                </div>
                </div>
                </div>
                HTML,
            ],
            [
                [
                    [
                        Ul::tag()->class('nav'),
                        Li::tag()->class('nav-item'),
                        Ul::tag()->class('submenu'),
                        Li::tag()->class('submenu-item'),
                    ],
                    '<a href="#">Leaf</a>',
                ],
                <<<HTML
                <ul class="nav">
                <li class="nav-item">
                <ul class="submenu">
                <li class="submenu-item">
                <a href="#">Leaf</a>
                </li>
                </ul>
                </li>
                </ul>
                HTML,
            ],
            [
                [
                    [
                        Table::tag()->class('table'),
                        Tr::tag(),
                        Td::tag()->class('cell'),
                    ],
                    'Cell',
                ],
                <<<HTML
                <table class="table">
                <tr>
                <td class="cell">
                Cell
                </td>
                </tr>
                </table>
                HTML,
            ],
            [
                [
                    [
                        Div::tag()->class('wrapper'),
                        Alert::tag()
                            ->class('alert')
                            ->dismissible(true),
                        Div::tag()->class('alert-body'),
                    ],
                    'Inner',
                ],
                <<<HTML
                <div class="wrapper">
                <div class="alert">
                <div class="alert-body">
                Inner
                </div>
                {$button}
                </div>
                </div>
                HTML,
            ],
        ];
    }

    /**
     * Pairs of product cards composed of 15 elements four levels deep, each child rendered into its parent.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function nestedChildren(): array
    {
        $pairs = [];

        for ($index = 1; $index <= 4; ++$index) {
            $pairs[] = [
                [
                    "card-{$index}",
                    "/media/product-{$index}.webp",
                    "Product {$index} & Sons",
                    "{$index}0% off",
                    "Hand-made in batch {$index}, ships in 2 days.",
                    [
                        [
                            "/products/{$index}/specs",
                            'Specifications',
                        ],
                        [
                            "/products/{$index}/reviews",
                            'Reviews <new>',
                        ],
                        [
                            "/products/{$index}/faq",
                            'Questions',
                        ],
                    ],
                    "/cart/add/{$index}",
                    'Add to cart',
                ],
                <<<HTML
                <div class="card" id="card-{$index}">
                <img class="card-img-top" src="/media/product-{$index}.webp" alt="Product {$index} &amp; Sons">
                <div class="card-body">
                <p class="card-title">
                Product {$index} &amp; Sons <span class="badge text-bg-secondary">{$index}0% off</span>
                </p>
                <p class="card-text">
                Hand-made in batch {$index}, ships in 2 days.
                </p>
                </div>
                <ul class="list-group list-group-flush">
                <li class="list-group-item">
                <a href="/products/{$index}/specs">Specifications</a>
                </li>
                <li class="list-group-item">
                <a href="/products/{$index}/reviews">Reviews &lt;new&gt;</a>
                </li>
                <li class="list-group-item">
                <a href="/products/{$index}/faq">Questions</a>
                </li>
                </ul>
                <div class="card-footer">
                <a class="btn btn-primary" href="/cart/add/{$index}">Add to cart</a>
                </div>
                </div>
                HTML,
            ];
        }

        return $pairs;
    }

    /**
     * Pairs of 100 prebuilt block elements opened with `begin()` inside each other and closed with `end()`.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function nestingDeepBeginEnd(): array
    {
        $levels = [];
        $opening = '';
        $closing = '';

        for ($depth = 1; $depth <= 100; ++$depth) {
            $levels[] = Div::tag()->class("depth-{$depth}");

            $opening .= "<div class=\"depth-{$depth}\">\n";
            $closing .= "\n</div>";
        }

        return [
            [
                [$levels, 'Leaf'],
                "{$opening}Leaf{$closing}",
            ],
        ];
    }

    /**
     * Pairs of 100 class names, each the class of a block element that wraps the HTML rendered by the previous one.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function nestingDeepContent(): array
    {
        $classes = [];
        $html = 'Leaf';

        for ($depth = 1; $depth <= 100; ++$depth) {
            $classes[] = "level-{$depth}";
            $html = "<div class=\"level-{$depth}\">\n{$html}\n</div>";
        }

        return [
            [
                [
                    $classes,
                    'Leaf',
                ],
                $html,
            ],
        ];
    }

    /**
     * Opens block elements with `begin()`, appends their content and closes them with `end()`.
     *
     * @param list<mixed> $batch Inputs of `begin-end` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    public static function renderBeginEnd(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{BaseBlock, string} $item
             */
            [$element, $content] = $item;

            $results[] = $element->begin() . $content . $element::end();
        }

        return $results;
    }

    /**
     * Composes product cards of 15 elements, rendering each child into its parent.
     *
     * @param list<mixed> $batch Inputs of `nested-children` cases.
     *
     * @return list<string> Rendered card of each call.
     */
    public static function renderCards(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{string, string, string, string, string, list<array{string, string}>, string, string} $item
             */
            [$id, $image, $title, $badge, $text, $links, $footerHref, $footerLabel] = $item;

            $listItems = [];

            foreach ($links as [$href, $label]) {
                $listItems[] = Li::tag()
                    ->class('list-group-item')
                    ->content(A::tag()->href($href)->content($label))
                    ->render();
            }

            $results[] = Div::tag()
                ->id($id)
                ->class('card')
                ->content(
                    Img::tag()
                        ->class('card-img-top')
                        ->src($image)
                        ->alt($title),
                    <<<HTML


                    HTML,
                    Div::tag()
                        ->class('card-body')
                        ->content(
                            P::tag()
                                ->class('card-title')
                                ->content($title, ' ')
                                ->content(
                                    Span::tag()
                                        ->class('badge text-bg-secondary')
                                        ->content($badge),
                                ),
                            <<<HTML


                            HTML,
                            P::tag()
                                ->class('card-text')
                                ->content($text),
                        ),
                    <<<HTML


                    HTML,
                    Ul::tag()
                        ->class('list-group list-group-flush')
                        ->content(new Markup(implode("\n", $listItems))),
                    <<<HTML


                    HTML,
                    Div::tag()
                        ->class('card-footer')
                        ->content(
                            A::tag()
                                ->href($footerHref)
                                ->class('btn btn-primary')
                                ->content($footerLabel),
                        ),
                )
                ->render();
        }

        return $results;
    }

    /**
     * Opens block elements with `begin()` inside each other, appends the content and closes them with `end()`.
     *
     * @param list<mixed> $batch Inputs of `begin-end-nested` cases.
     *
     * @return list<string> Rendered elements of each call.
     */
    public static function renderNestedBeginEnd(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{list<BaseBlock>, string} $item
             */
            [$levels, $content] = $item;

            $html = '';

            foreach ($levels as $level) {
                $html .= $level->begin();
            }

            $html .= $content;

            foreach (array_reverse($levels) as $level) {
                $html .= $level::end();
            }

            $results[] = $html;
        }

        return $results;
    }

    /**
     * Wraps the content in block elements, each one rendered into the next.
     *
     * @param list<mixed> $batch Inputs of `nesting-deep-content` cases.
     *
     * @return list<string> Rendered elements of each call.
     */
    public static function renderNestedContent(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{list<string>, string} $item
             */
            [$classes, $html] = $item;

            foreach ($classes as $class) {
                $html = Div::tag()
                    ->class($class)
                    ->content(new Markup($html))
                    ->render();
            }

            $results[] = $html;
        }

        return $results;
    }
}
