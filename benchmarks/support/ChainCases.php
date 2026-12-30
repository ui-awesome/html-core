<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support;

use uiawesome\html\core\benchmarks\support\stub\{A, Div, Img, Input, InputText, Label};
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Block, Inline, Lists};
use uiawesome\html\core\Markup;

/**
 * Cases of immutable setter chains on block, inline, input and void elements.
 *
 * A method named after a case lists distinct inputs with the exact output each one must return, and the other methods
 * make one call for each input. {@see Corpus} for the name, the runner and the repetitions of each case.
 */
final class ChainCases
{
    /**
     * Replaces, merges, adds and removes attributes of a block element through the attribute methods, then renders it.
     *
     * @param list<mixed> $batch Inputs of `chain-attributes` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    public static function buildAttributeChains(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{mixed[], mixed[], string, mixed, string, string} $item
             */
            [$replace, $merge, $key, $value, $remove, $content] = $item;

            $results[] = Div::tag()
                ->replaceAttributes($replace)
                ->attributes($merge)
                ->addAttribute($key, $value)
                ->removeAttribute($remove)
                ->content($content)
                ->render();
        }

        return $results;
    }

    /**
     * Builds block elements with a chain of eight setters and renders them.
     *
     * @param list<mixed> $batch Inputs of `chain-block` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    public static function buildBlockChains(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{string, string, mixed[], mixed[], string, string, string} $item
             */
            [$id, $class, $data, $aria, $role, $content, $html] = $item;

            $results[] = Div::tag()
                ->id($id)
                ->class($class)
                ->dataAttributes($data)
                ->ariaAttributes($aria)
                ->role($role)
                ->content($content)
                ->content(new Markup($html))
                ->render();
        }

        return $results;
    }

    /**
     * Builds block elements with every global attribute setter, most of them validated, and renders them.
     *
     * @param list<mixed> $batch Inputs of `chain-global-attributes` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    public static function buildGlobalAttributeChains(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{
             *     string,
             *     string,
             *     bool,
             *     bool,
             *     string,
             *     string,
             *     bool,
             *     mixed[]|string,
             *     int,
             *     string,
             *     bool,
             *     mixed[],
             *     string,
             * } $item
             */
            [
                $accesskey,
                $dir,
                $draggable,
                $hidden,
                $lang,
                $role,
                $spellcheck,
                $style,
                $tabindex,
                $title,
                $translate,
                $events,
                $content,
            ] = $item;

            $results[] = Div::tag()
                ->accesskey($accesskey)
                ->dir($dir)
                ->draggable($draggable)
                ->hidden($hidden)
                ->lang($lang)
                ->role($role)
                ->spellcheck($spellcheck)
                ->style($style)
                ->tabIndex($tabindex)
                ->title($title)
                ->translate($translate)
                ->events($events)
                ->content($content)
                ->render();
        }

        return $results;
    }

    /**
     * Builds links with an icon prefix, a suffix and a template, and renders them.
     *
     * @param list<mixed> $batch Inputs of `chain-inline` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    public static function buildInlineChains(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{string, string, string, string, string, string, mixed[], string} $item
             */
            [$href, $class, $content, $prefix, $icon, $suffix, $suffixAttributes, $template] = $item;

            $results[] = A::tag()
                ->href($href)
                ->class($class)
                ->content($content)
                ->prefix($prefix)
                ->prefixTag(Inline::I)
                ->prefixClass($icon)
                ->suffix($suffix)
                ->suffixTag(Inline::SPAN)
                ->suffixAttributes($suffixAttributes)
                ->template($template)
                ->render();
        }

        return $results;
    }

    /**
     * Builds text inputs with a label prefix and a chain of setters, and renders them.
     *
     * @param list<mixed> $batch Inputs of `chain-input` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    public static function buildInputChains(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{string, string, string, string, string, string, string} $item
             */
            [$id, $name, $value, $placeholder, $class, $describedBy, $label] = $item;

            $results[] = InputText::tag()
                ->id($id)
                ->name($name)
                ->value($value)
                ->placeholder($placeholder)
                ->class($class)
                ->required(true)
                ->form('profile')
                ->addAriaAttribute('describedby', $describedBy)
                ->prefix($label)
                ->prefixTag(Inline::LABEL)
                ->prefixAttributes(['for' => $id, 'class' => 'form-label'])
                ->render();
        }

        return $results;
    }

    /**
     * Builds images with a chain of setters and renders them.
     *
     * @param list<mixed> $batch Inputs of `chain-void` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    public static function buildVoidChains(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{string, string, int, int, string} $item
             */
            [$src, $alt, $width, $height, $class] = $item;

            $results[] = Img::tag()
                ->src($src)
                ->alt($alt)
                ->width($width)
                ->height($height)
                ->class($class)
                ->addAttribute('loading', 'lazy')
                ->addAttribute('decoding', 'async')
                ->render();
        }

        return $results;
    }

    /**
     * Pairs of attribute arrays replaced, merged with nested `data`, `aria`, `class` and `style` values, extended by
     * one key and reduced by another.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function chainAttributes(): array
    {
        return [
            [
                [
                    [
                        'id' => 'panel-1',
                        'class' => 'panel',
                    ],
                    [
                        'data-state' => 'open',
                        'title' => 'Panel',
                    ],
                    'role',
                    'tabpanel',
                    'title',
                    'Panel body',
                ],
                <<<HTML
                <div class="panel" id="panel-1" role="tabpanel" data-state="open">
                Panel body
                </div>
                HTML,
            ],
            [
                [
                    [
                        'id' => 'row-2',
                        'class' => 'row',
                    ],
                    [
                        'data' => [
                            'index' => 2,
                            'kind' => 'odd',
                        ],
                        'hidden' => true,
                    ],
                    'aria-selected',
                    'true',
                    'hidden',
                    'Row 2',
                ],
                <<<HTML
                <div class="row" id="row-2" data-index="2" data-kind="odd" aria-selected="true">
                Row 2
                </div>
                HTML,
            ],
            [
                [
                    ['class' => 'list-group-item'],
                    [
                        'id' => 'item-3',
                        'tabindex' => 0,
                    ],
                    'data-id',
                    3,
                    'tabindex',
                    'Item <3>',
                ],
                <<<HTML
                <div class="list-group-item" id="item-3" data-id="3">
                Item &lt;3&gt;
                </div>
                HTML,
            ],
            [
                [
                    ['id' => 'nav'],
                    [
                        'class' => [
                            'nav',
                            'flex-column',
                        ],
                        'style' => ['width' => '240px'],
                    ],
                    'aria-orientation',
                    'vertical',
                    'id',
                    'Navigation',
                ],
                <<<HTML
                <div class="nav flex-column" style='width: 240px;' aria-orientation="vertical">
                Navigation
                </div>
                HTML,
            ],
            [
                [
                    [
                        'id' => 'cart',
                        'class' => 'offcanvas',
                    ],
                    [
                        'aria' => [
                            'labelledby' => 'cart-title',
                            'modal' => true,
                        ],
                    ],
                    'data-bs-scroll',
                    'true',
                    'class',
                    'Cart is empty',
                ],
                <<<HTML
                <div id="cart" aria-labelledby="cart-title" aria-modal="true" data-bs-scroll="true">
                Cart is empty
                </div>
                HTML,
            ],
        ];
    }

    /**
     * Pairs of block elements with an ID, classes, `data` and `aria` attributes, a role, encoded content and raw HTML.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function chainBlock(): array
    {
        return [
            [
                [
                    'card-1',
                    'card shadow-sm',
                    ['id' => 1],
                    ['labelledby' => 'card-1-title'],
                    'region',
                    'Intro & summary',
                    '<p>Body</p>',
                ],
                <<<HTML
                <div class="card shadow-sm" id="card-1" role="region" data-id="1" aria-labelledby="card-1-title">
                Intro &amp; summary<p>Body</p>
                </div>
                HTML,
            ],
            [
                [
                    'alert-2',
                    'alert alert-warning d-flex',
                    ['dismiss' => 'alert'],
                    ['live' => 'assertive'],
                    'alert',
                    'Disk almost full',
                    '<a href="/storage">Free space</a>',
                ],
                <<<HTML
                <div class="alert alert-warning d-flex" id="alert-2" role="alert" data-dismiss="alert" aria-live="assertive">
                Disk almost full<a href="/storage">Free space</a>
                </div>
                HTML,
            ],
            [
                [
                    'sidebar',
                    'col-md-3 sidebar',
                    [
                        'state' => 'open',
                        'width' => 280,
                    ],
                    ['label' => 'Sidebar'],
                    'complementary',
                    '',
                    '<nav>Links</nav>',
                ],
                <<<HTML
                <div class="col-md-3 sidebar" id="sidebar" role="complementary" data-state="open" data-width="280" aria-label="Sidebar">
                <nav>Links</nav>
                </div>
                HTML,
            ],
            [
                [
                    'toast-4',
                    'toast fade show',
                    [
                        'autohide' => 'false',
                        'delay' => 5000,
                    ],
                    [
                        'live' => 'polite',
                        'atomic' => 'true',
                    ],
                    'status',
                    'Saved at 10:42',
                    '',
                ],
                <<<HTML
                <div class="toast fade show" id="toast-4" role="status" data-autohide="false" data-delay="5000" aria-live="polite" aria-atomic="true">
                Saved at 10:42
                </div>
                HTML,
            ],
            [
                [
                    'modal-5',
                    'modal-dialog modal-dialog-centered',
                    ['backdrop' => 'static'],
                    [
                        'modal' => 'true',
                        'labelledby' => 'modal-5-title',
                    ],
                    'dialog',
                    'Confirm the "delete" action',
                    '<button>OK</button>',
                ],
                <<<HTML
                <div class="modal-dialog modal-dialog-centered" id="modal-5" role="dialog" data-backdrop="static" aria-modal="true" aria-labelledby="modal-5-title">
                Confirm the "delete" action<button>OK</button>
                </div>
                HTML,
            ],
            [
                [
                    'résumé',
                    'profile carte-blanche',
                    ['lang' => 'fr'],
                    ['label' => 'Résumé de profil'],
                    'article',
                    'Été à Montréal',
                    '',
                ],
                <<<HTML
                <div class="profile carte-blanche" id="résumé" role="article" data-lang="fr" aria-label="Résumé de profil">
                Été à Montréal
                </div>
                HTML,
            ],
        ];
    }

    /**
     * Pairs of block elements built with every global attribute setter: booleans, strings, enumerated values checked
     * against their allowed values, `style` arrays and strings, and event handlers.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function chainGlobalAttributes(): array
    {
        return [
            [
                [
                    's',
                    'ltr',
                    false,
                    false,
                    'en',
                    'search',
                    false,
                    [
                        'display' => 'flex',
                        'gap' => '1rem',
                    ],
                    0,
                    'Search the site',
                    true,
                    ['submit' => 'return validate(this)'],
                    'Search',
                ],
                <<<HTML
                <div title="Search the site" role="search" tabindex="0" style='display: flex; gap: 1rem;' accesskey="s" dir="ltr" draggable="false" lang="en" spellcheck="false" translate="yes" onsubmit="return validate(this)">
                Search
                </div>
                HTML,
            ],
            [
                [
                    'm',
                    'rtl',
                    true,
                    false,
                    'ar',
                    'menu',
                    false,
                    'color: #333;',
                    -1,
                    'القائمة',
                    false,
                    [
                        'click' => 'toggle()',
                        'keydown' => 'onKey(event)',
                    ],
                    'القائمة الرئيسية',
                ],
                <<<HTML
                <div title="القائمة" role="menu" tabindex="-1" style='color: #333;' accesskey="m" dir="rtl" draggable="true" lang="ar" spellcheck="false" translate="no" onclick="toggle()" onkeydown="onKey(event)">
                القائمة الرئيسية
                </div>
                HTML,
            ],
            [
                [
                    'h',
                    'auto',
                    false,
                    true,
                    'en-GB',
                    'note',
                    true,
                    [
                        'margin-top' => '0',
                        'opacity' => 0.5,
                    ],
                    2,
                    "Tom's note",
                    true,
                    [],
                    'Hidden note',
                ],
                <<<HTML
                <div title="Tom&apos;s note" role="note" tabindex="2" style='margin-top: 0; opacity: 0.5;' accesskey="h" dir="auto" draggable="false" hidden lang="en-GB" spellcheck="true" translate="yes">
                Hidden note
                </div>
                HTML,
            ],
            [
                [
                    'k',
                    'ltr',
                    true,
                    false,
                    'ja',
                    'listitem',
                    false,
                    ['font-weight' => 'bold'],
                    3,
                    '日本語',
                    false,
                    ['dragstart' => 'drag(event)'],
                    'ドラッグ',
                ],
                <<<HTML
                <div title="日本語" role="listitem" tabindex="3" style='font-weight: bold;' accesskey="k" dir="ltr" draggable="true" lang="ja" spellcheck="false" translate="no" ondragstart="drag(event)">
                ドラッグ
                </div>
                HTML,
            ],
            [
                [
                    'd',
                    'ltr',
                    false,
                    false,
                    'de',
                    'region',
                    true,
                    [],
                    1,
                    'Größe & Gewicht',
                    true,
                    [
                        'mouseenter' => 'show()',
                        'mouseleave' => 'hide()',
                    ],
                    'Übersicht',
                ],
                <<<HTML
                <div title="Größe &amp; Gewicht" role="region" tabindex="1" accesskey="d" dir="ltr" draggable="false" lang="de" spellcheck="true" translate="yes" onmouseenter="show()" onmouseleave="hide()">
                Übersicht
                </div>
                HTML,
            ],
        ];
    }

    /**
     * Pairs of links with an icon prefix and a suffix, rendered through six templates.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function chainInline(): array
    {
        return [
            [
                [
                    '/',
                    'nav-link active',
                    'Home',
                    '',
                    'bi bi-house',
                    '3',
                    ['class' => 'badge'],
                    '{prefix}{tag}{suffix}',
                ],
                '<i class="bi bi-house"></i><a class="nav-link active" href="/">Home</a><span class="badge">3</span>',
            ],
            [
                [
                    '/inbox',
                    'nav-link',
                    'Inbox',
                    'New',
                    'visually-hidden',
                    '12',
                    [
                        'class' => 'badge rounded-pill',
                        'aria-label' => '12 unread',
                    ],
                    <<<HTML
                    {prefix}
                    {tag}
                    {suffix}
                    HTML,
                ],
                <<<HTML
                <i class="visually-hidden">New</i>
                <a class="nav-link" href="/inbox">Inbox</a>
                <span class="badge rounded-pill" aria-label="12 unread">12</span>
                HTML,
            ],
            [
                [
                    '/settings',
                    'dropdown-item',
                    'Settings & privacy',
                    '',
                    'bi bi-gear',
                    'Ctrl+,',
                    ['class' => 'shortcut text-muted'],
                    <<<HTML
                    {prefix}{tag}
                    {suffix}
                    HTML,
                ],
                <<<HTML
                <i class="bi bi-gear"></i><a class="dropdown-item" href="/settings">Settings &amp; privacy</a>
                <span class="shortcut text-muted">Ctrl+,</span>
                HTML,
            ],
            [
                [
                    'https://example.com/docs?page=2&lang=en',
                    'link-secondary',
                    'Documentation',
                    '',
                    'bi bi-box-arrow-up-right',
                    'external',
                    ['class' => 'visually-hidden'],
                    '<li class="nav-item">\n{prefix}{tag}{suffix}\n</li>',
                ],
                <<<HTML
                <li class="nav-item">
                <i class="bi bi-box-arrow-up-right"></i><a class="link-secondary" href="https://example.com/docs?page=2&amp;lang=en">Documentation</a><span class="visually-hidden">external</span>
                </li>
                HTML,
            ],
            [
                [
                    '#top',
                    'back-to-top',
                    'Back to top',
                    '↑',
                    'arrow',
                    'Esc',
                    ['class' => 'kbd'],
                    '{tag}',
                ],
                '<a class="back-to-top" href="#top">Back to top</a>',
            ],
            [
                [
                    '/café',
                    'nav-link lien-été',
                    'Café crème',
                    '',
                    'bi bi-cup-hot',
                    'nouveau',
                    [
                        'class' => 'badge',
                        'lang' => 'fr',
                    ],
                    "{prefix}\r\n{tag}\r\n{suffix}",
                ],
                <<<HTML
                <i class="bi bi-cup-hot"></i>
                <a class="nav-link lien-été" href="/café">Café crème</a>
                <span class="badge" lang="fr">nouveau</span>
                HTML,
            ],
        ];
    }

    /**
     * Pairs of text inputs with an ID, a name, a value, a placeholder, classes, an `aria` reference and a label.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function chainInput(): array
    {
        $pairs = [];

        $inputs = [
            [
                'email',
                'User[email]',
                'ana@example.com',
                'name@example.com',
                'form-control',
                'Email address',
            ],
            [
                'password',
                'User[password]',
                '',
                'Password',
                'form-control form-control-lg',
                'Password',
            ],
            [
                'first-name',
                'User[firstName]',
                'Ana',
                'First name',
                'form-control',
                'First name',
            ],
            [
                'city',
                'Address[city]',
                'São Paulo',
                'City',
                'form-control is-valid',
                'City',
            ],
            [
                'coupon',
                'Order[coupon]',
                'SAVE"10"',
                'Coupon & code',
                'form-control text-uppercase',
                'Coupon',
            ],
            [
                'phone',
                'Contact[phone]',
                '+1 555 0100',
                '+1 555 0100',
                'form-control',
                'Phone',
            ],
        ];

        foreach ($inputs as [$id, $name, $value, $placeholder, $class, $label]) {
            $encodedValue = $value === 'SAVE"10"' ? 'SAVE&quot;10&quot;' : $value;

            $encodedPlaceholder = $placeholder === 'Coupon & code' ? 'Coupon &amp; code' : $placeholder;

            $pairs[] = [
                [
                    $id,
                    $name,
                    $value,
                    $placeholder,
                    $class,
                    "{$id}-help",
                    $label,
                ],
                <<<HTML
                <label class="form-label" for="{$id}">{$label}</label>
                <input class="{$class}" id="{$id}" name="{$name}" type="text" value="{$encodedValue}" form="profile" placeholder="{$encodedPlaceholder}" required aria-describedby="{$id}-help">
                HTML,
            ];
        }

        return $pairs;
    }

    /**
     * Pairs of images with a source, alternative text, dimensions and classes, some of them to encode.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function chainVoid(): array
    {
        return [
            [
                [
                    '/media/hero.webp',
                    'Mountains at dawn',
                    1200,
                    600,
                    'img-fluid rounded',
                ],
                '<img class="img-fluid rounded" src="/media/hero.webp" alt="Mountains at dawn" width="1200"'
                . ' height="600" loading="lazy" decoding="async">',
            ],
            [
                [
                    '/media/avatar-7.png',
                    'Ana & Bo',
                    48,
                    48,
                    'rounded-circle',
                ],
                '<img class="rounded-circle" src="/media/avatar-7.png" alt="Ana &amp; Bo" width="48" height="48"'
                . ' loading="lazy" decoding="async">',
            ],
            [
                [
                    'https://cdn.example.com/p/12.jpg?w=320&h=180',
                    'Product 12',
                    320,
                    180,
                    'card-img-top',
                ],
                '<img class="card-img-top" src="https://cdn.example.com/p/12.jpg?w=320&amp;h=180" alt="Product 12"'
                . ' width="320" height="180" loading="lazy" decoding="async">',
            ],
            [
                [
                    '/media/logo.svg',
                    'Logo',
                    120, 40,
                    'navbar-brand-logo',
                ],
                '<img class="navbar-brand-logo" src="/media/logo.svg" alt="Logo" width="120" height="40"'
                . ' loading="lazy" decoding="async">',
            ],
            [
                [
                    '/media/chart.png',
                    'Sales "Q4"',
                    640,
                    360,
                    'img-thumbnail',
                ],
                '<img class="img-thumbnail" src="/media/chart.png" alt="Sales &quot;Q4&quot;" width="640"'
                . ' height="360" loading="lazy" decoding="async">',
            ],
            [
                [
                    '/media/été.jpg',
                    'Plage en été',
                    800,
                    533,
                    'figure-img img-fluid',
                ],
                '<img class="figure-img img-fluid" src="/media/été.jpg" alt="Plage en été" width="800" height="533"'
                . ' loading="lazy" decoding="async">',
            ],
        ];
    }
}
