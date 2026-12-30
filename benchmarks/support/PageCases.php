<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support;

use Error;
use uiawesome\html\core\benchmarks\support\stub\{
    A,
    Alert,
    Container,
    Div,
    FieldInput,
    Hr,
    Img,
    Input,
    Label,
    Li,
    P,
    Part,
    Span,
    Table,
    Td,
    Theme as BenchTheme,
    Tr,
    Ul,
};
use uiawesome\html\core\interop\{Block, Lists};
use uiawesome\html\core\Markup;
use uiawesome\theme\Theme;
use UnitEnum;

use function implode;
use function intdiv;

/**
 * Cases of a page of 1,000 elements of mixed shapes.
 *
 * A method named after a case lists distinct inputs with the exact output each one must return, and the other methods
 * make one call for each input. {@see Corpus} for the name, the runner and the repetitions of each case.
 */
final class PageCases
{
    /**
     * Pairs of the 100 blocks of a page of 1,000 elements: navigation lists, cards, forms, tables and alerts with
     * badges and buttons configured by the theme, 10 elements each.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function page(): array
    {
        $theme = BenchTheme::create();
        $pairs = [];

        for ($block = 0; $block < 100; ++$block) {
            $pairs[] = match ($block % 5) {
                0 => self::pageNav($block),
                1 => self::pageCard($block),
                2 => self::pageForm($block),
                3 => self::pageTable($block),
                default => self::pageAlerts($block, $theme),
            };
        }

        return $pairs;
    }

    /**
     * Pair of a page block with a dismissible alert, four badges and two buttons configured by the theme, a paragraph
     * and a rule.
     *
     * @param int $block Index of the block in the page.
     * @param Theme $theme Theme that answers for the parts of the block.
     *
     * @return array{mixed, mixed}
     */
    public static function pageAlerts(int $block, Theme $theme): array
    {
        $variant = match (intdiv($block, 5) % 4) {
            0 => 'primary',
            1 => 'success',
            2 => 'warning',
            default => 'danger',
        };

        $part = match ($variant) {
            'primary' => Part::ALERT_PRIMARY,
            'success' => Part::ALERT_SUCCESS,
            'warning' => Part::ALERT_WARNING,
            default => Part::ALERT_DANGER,
        };

        return [
            [
                'alerts',
                [
                    'theme' => $theme,
                    'part' => $part,
                    'message' => "Batch {$block} finished with 3 warnings.",
                    'badges' => [
                        [
                            Part::BADGE_PRIMARY,
                            'New',
                        ],
                        [
                            Part::BADGE_INFO,
                            "{$block}",
                        ],
                        [
                            Part::BADGE_LIGHT,
                            'Draft',
                        ],
                        [
                            Part::BADGE_DARK,
                            'v2',
                        ],
                    ],
                    'buttons' => [
                        [
                            Part::BUTTON_OUTLINE_PRIMARY,
                            "/batches/{$block}",
                            'Open',
                        ],
                        [
                            Part::BUTTON_OUTLINE_DANGER,
                            "/batches/{$block}/delete",
                            'Delete',
                        ],
                    ],
                    'note' => "Batch {$block} log & details.",
                ],
            ],
            <<<HTML
            <div class="alert alert-{$variant} alert-dismissible" role="alert">
            Batch {$block} finished with 3 warnings.
            <button class="btn-close" type="button" aria-label="Close"></button>
            </div>
            <div class="d-flex gap-2">
            <span class="badge text-bg-primary">New</span>
            <span class="badge text-bg-info">{$block}</span>
            <span class="badge text-bg-light">Draft</span>
            <span class="badge text-bg-dark">v2</span>
            <a class="btn btn-outline-primary btn-sm" href="/batches/{$block}" role="button">Open</a>
            <a class="btn btn-outline-danger btn-sm" href="/batches/{$block}/delete" role="button">Delete</a>
            </div>
            <p class="small">
            Batch {$block} log &amp; details.
            </p>
            <hr>
            HTML,
        ];
    }

    /**
     * Pair of a page block with a product card inside a container: image, title with a badge, text, link and footer.
     *
     * @param int $block Index of the block in the page.
     *
     * @return array{mixed, mixed}
     */
    public static function pageCard(int $block): array
    {
        return [
            [
                'card',
                [
                    'id' => "card-{$block}",
                    'image' => "/media/card-{$block}.webp",
                    'title' => "Product {$block}",
                    'badge' => "#{$block}",
                    'text' => "Hand-made item {$block} & free shipping.",
                    'href' => "/products/{$block}",
                    'footer' => "Updated {$block} minutes ago",
                ],
            ],
            <<<HTML
            <div class="container">
            <div class="card h-100" id="card-{$block}">
            <img class="card-img-top" src="/media/card-{$block}.webp" alt="Product {$block}" width="320" height="180">
            <div class="card-body">
            <p class="card-title">
            Product {$block} <span class="badge text-bg-secondary">#{$block}</span>
            </p>
            <p class="card-text">
            Hand-made item {$block} &amp; free shipping.
            </p>
            <a class="btn btn-primary" href="/products/{$block}">View</a>
            </div>
            <div class="card-footer">
            <span class="text-body-secondary">Updated {$block} minutes ago</span>
            </div>
            </div>
            </div>
            HTML,
        ];
    }

    /**
     * Pair of a page block with a form row: two fields with label, hint and error, a checkbox with its label and a
     * submit button.
     *
     * @param int $block Index of the block in the page.
     *
     * @return array{mixed, mixed}
     */
    public static function pageForm(int $block): array
    {
        $error = $block % 2 === 0 ? '' : 'Name is required.';
        $errorHtml = $error === '' ? '' : "\n<span class=\"invalid-feedback\">{$error}</span>";

        return [
            [
                'form',
                [
                    'id' => "form-{$block}",
                    'email' => "email-{$block}",
                    'emailName' => "Contact{$block}[email]",
                    'hint' => "We reply within {$block} hours.",
                    'name' => "name-{$block}",
                    'nameName' => "Contact{$block}[name]",
                    'error' => $error,
                    'remember' => "remember-{$block}",
                    'rememberName' => "Contact{$block}[remember]",
                ],
            ],
            <<<HTML
            <div class="row g-3" id="form-{$block}">
            <div class="col-md-6">
            <label for="email-{$block}">Email</label>
            <input class="form-control" id="email-{$block}" name="Contact{$block}[email]" type="email">
            <small class="form-text">We reply within {$block} hours.</small>
            </div>
            <div class="col-md-6">
            <label for="name-{$block}">Name</label>
            <input class="form-control" id="name-{$block}" name="Contact{$block}[name]" type="text">{$errorHtml}
            </div>
            <div class="col-12 form-check">
            <input class="form-check-input" id="remember-{$block}" name="Contact{$block}[remember]" type="checkbox" value="1">
            <label class="form-check-label" for="remember-{$block}">Remember me</label>
            </div>
            <div class="col-12">
            <input class="btn btn-primary" type="submit" value="Send">
            </div>
            </div>
            HTML,
        ];
    }

    /**
     * Pair of a page block with a navigation list of four links and a rule.
     *
     * @param int $block Index of the block in the page.
     *
     * @return array{mixed, mixed}
     */
    public static function pageNav(int $block): array
    {
        return [
            [
                'nav',
                [
                    'id' => "nav-{$block}",
                    'links' => [
                        [
                            "/section-{$block}/overview",
                            "Overview {$block}",
                            true,
                        ],
                        [
                            "/section-{$block}/details",
                            'Details',
                            false,
                        ],
                        [
                            "/section-{$block}/reviews",
                            'Reviews & ratings',
                            false,
                        ],
                        [
                            "/section-{$block}/faq",
                            'FAQ',
                            false,
                        ],
                    ],
                ],
            ],
            <<<HTML
            <ul class="nav nav-pills" id="nav-{$block}">
            <li class="nav-item">
            <a class="nav-link active" href="/section-{$block}/overview">Overview {$block}</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="/section-{$block}/details">Details</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="/section-{$block}/reviews">Reviews &amp; ratings</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="/section-{$block}/faq">FAQ</a>
            </li>
            </ul>
            <hr class="my-2">
            HTML,
        ];
    }

    /**
     * Pair of a page block with a table of three rows of two cells.
     *
     * @param int $block Index of the block in the page.
     *
     * @return array{mixed, mixed}
     */
    public static function pageTable(int $block): array
    {
        return [
            [
                'table',
                [
                    'id' => "table-{$block}",
                    'rows' => [
                        [
                            'SKU',
                            "P-{$block}",
                        ],
                        [
                            'Price',
                            "{$block}.99 EUR",
                        ],
                        [
                            'Stock',
                            "{$block} units",
                        ],
                    ],
                ],
            ],
            <<<HTML
            <table class="table table-sm" id="table-{$block}">
            <tr>
            <td>
            SKU
            </td>
            <td class="text-end">
            P-{$block}
            </td>
            </tr>
            <tr>
            <td>
            Price
            </td>
            <td class="text-end">
            {$block}.99 EUR
            </td>
            </tr>
            <tr>
            <td>
            Stock
            </td>
            <td class="text-end">
            {$block} units
            </td>
            </tr>
            </table>
            HTML,
        ];
    }

    /**
     * Renders a page block with a dismissible alert, badges and buttons configured by the theme, a paragraph and a
     * rule.
     *
     * @param array<string, mixed> $data Values of the block.
     *
     * @return string Rendered block.
     */
    public static function renderPageAlerts(array $data): string
    {
        /**
         * @var array{
         *     theme: Theme,
         *     part: UnitEnum,
         *     message: string,
         *     badges: list<array{UnitEnum, string}>,
         *     buttons: list<array{UnitEnum, string, string}>,
         *     note: string,
         * } $data
         */
        [
            'theme' => $theme,
            'part' => $part,
            'message' => $message,
            'badges' => $badgeList,
            'buttons' => $buttonList,
            'note' => $note,
        ] = $data;

        $badges = [];

        foreach ($badgeList as [$badgePart, $label]) {
            $badges[] = Span::tag()
                ->theme($theme, $badgePart)
                ->content($label)
                ->render();
        }

        $buttons = [];

        foreach ($buttonList as [$buttonPart, $href, $label]) {
            $buttons[] = A::tag()
                ->theme($theme, $buttonPart, Part::BUTTON_SMALL)
                ->href($href)
                ->content($label)
                ->render();
        }

        return Alert::tag()
            ->theme($theme, $part, Part::ALERT_DISMISSIBLE)
            ->content($message)
            ->render()
            . "\n"
            . Div::tag()
                ->class('d-flex gap-2')
                ->content(new Markup(implode("\n", $badges)), "\n", new Markup(implode("\n", $buttons)))
                ->render()
            . "\n"
            . P::tag()
                ->class('small')
                ->content($note)
                ->render()
            . "\n"
            . Hr::tag()->render();
    }

    /**
     * Renders a page block with a product card inside a container.
     *
     * @param array<string, mixed> $data Values of the block.
     *
     * @return string Rendered block.
     */
    public static function renderPageCard(array $data): string
    {
        /**
         * @var array{
         *     id: string,
         *     image: string,
         *     title: string,
         *     badge: string,
         *     text: string,
         *     href: string,
         *     footer: string,
         * } $data
         */
        [
            'id' => $id,
            'image' => $image,
            'title' => $title,
            'badge' => $badge,
            'text' => $text,
            'href' => $href,
            'footer' => $footer,
        ] = $data;

        $card = Div::tag()
            ->id($id)
            ->class('card h-100')
            ->content(
                Img::tag()
                    ->class('card-img-top')
                    ->src($image)
                    ->alt($title)
                    ->width(320)
                    ->height(180),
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
                        <<<HTML


                        HTML,
                        A::tag()
                            ->href($href)
                            ->class('btn btn-primary')
                            ->content('View'),
                    ),
                <<<HTML


                HTML,
                Div::tag()
                    ->class('card-footer')
                    ->content(
                        Span::tag()
                            ->class('text-body-secondary')
                            ->content($footer),
                    ),
            );

        return Container::tag()
            ->content($card)
            ->render();
    }

    /**
     * Renders a page block with a form row of two fields, a checkbox and a submit button.
     *
     * @param array<string, mixed> $data Values of the block.
     *
     * @return string Rendered block.
     */
    public static function renderPageForm(array $data): string
    {
        /**
         * @var array{
         *     id: string,
         *     email: string,
         *     emailName: string,
         *     hint: string,
         *     name: string,
         *     nameName: string,
         *     error: string,
         *     remember: string,
         *     rememberName: string,
         * } $data
         */
        [
            'id' => $id,
            'email' => $email,
            'emailName' => $emailName,
            'hint' => $hint,
            'name' => $name,
            'nameName' => $nameName,
            'error' => $error,
            'remember' => $remember,
            'rememberName' => $rememberName,
        ] = $data;

        return Div::tag()
            ->class('row g-3')
            ->id($id)
            ->content(
                Div::tag()
                    ->class('col-md-6')
                    ->content(
                        FieldInput::tag()
                            ->id($email)
                            ->name($emailName)
                            ->type('email')
                            ->class('form-control')
                            ->label('Email')
                            ->hint($hint),
                    ),
                <<<HTML


                HTML,
                Div::tag()
                    ->class('col-md-6')
                    ->content(
                        FieldInput::tag()
                            ->id($name)
                            ->name($nameName)
                            ->type('text')
                            ->class('form-control')
                            ->label('Name')
                            ->error($error),
                    ),
                <<<HTML


                HTML,
                Div::tag()
                    ->class('col-12 form-check')
                    ->content(
                        Input::tag()
                            ->type('checkbox')
                            ->class('form-check-input')
                            ->id($remember)
                            ->name($rememberName)
                            ->value(1),
                        <<<HTML


                        HTML,
                        Label::tag()
                            ->class('form-check-label')
                            ->for($remember)
                            ->content('Remember me'),
                    ),
                <<<HTML


                HTML,
                Div::tag()
                    ->class('col-12')
                    ->content(
                        Input::tag()
                            ->type('submit')
                            ->class('btn btn-primary')
                            ->value('Send'),
                    ),
            )
            ->render();
    }

    /**
     * Renders a page block with a navigation list of links and a rule.
     *
     * @param array<string, mixed> $data Values of the block.
     *
     * @return string Rendered block.
     */
    public static function renderPageNav(array $data): string
    {
        /**
         * @var array{id: string, links: list<array{string, string, bool}>} $data
         */
        ['id' => $id, 'links' => $links] = $data;

        $items = [];

        foreach ($links as [$href, $label, $active]) {
            $items[] = Li::tag()
                ->class('nav-item')
                ->content(
                    A::tag()
                        ->href($href)
                        ->class($active ? 'nav-link active' : 'nav-link')
                        ->content($label),
                )
                ->render();
        }

        return Ul::tag()
            ->class('nav nav-pills')
            ->id($id)
            ->content(new Markup(implode("\n", $items)))
            ->render()
            . "\n"
            . Hr::tag()
                ->class('my-2')
                ->render();
    }

    /**
     * Renders the blocks of a page.
     *
     * @param list<mixed> $batch Inputs of `page` cases.
     *
     * @return list<string> Rendered block of each call.
     */
    public static function renderPages(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{string, array<string, mixed>} $item
             */
            [$shape, $data] = $item;

            $results[] = match ($shape) {
                'alerts' => self::renderPageAlerts($data),
                'card' => self::renderPageCard($data),
                'form' => self::renderPageForm($data),
                'nav' => self::renderPageNav($data),
                default => self::renderPageTable($data),
            };
        }

        return $results;
    }

    /**
     * Renders a page block with a table of rows of two cells.
     *
     * @param array<string, mixed> $data Values of the block.
     *
     * @return string Rendered block.
     */
    public static function renderPageTable(array $data): string
    {
        /**
         * @var array{id: string, rows: list<array{string, string}>} $data
         */
        ['id' => $id, 'rows' => $rows] = $data;

        $cells = [];

        foreach ($rows as [$name, $value]) {
            $cells[] = Tr::tag()
                ->content(
                    Td::tag()
                        ->content($name),
                    <<<HTML


                    HTML,
                    Td::tag()
                            ->class('text-end')
                            ->content($value),
                )
                ->render();
        }

        return Table::tag()
            ->class('table table-sm')
            ->id($id)
            ->content(new Markup(implode("\n", $cells)))
            ->render();
    }
}
