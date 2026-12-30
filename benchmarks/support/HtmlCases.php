<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support;

use BackedEnum;
use uiawesome\html\core\benchmarks\support\stub\{
    A,
    Input,
    Table,
};
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Block, Inline, Lists, MetadataVoid, Table as TableTag, Voids};

/**
 * Cases of the `Html` renderer.
 *
 * A method named after a case lists distinct inputs with the exact output each one must return, and the other methods
 * make one call for each input. {@see Corpus} for the name, the runner and the repetitions of each case.
 */
final class HtmlCases
{
    /**
     * Pairs of block, list, table and form tags with attributes and content, rendered by `Html::begin()` and
     * `Html::end()`, including the `pre` and `textarea` tags without presentation newlines.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function htmlBeginEnd(): array
    {
        return [
            [
                [
                    Block::DIV,
                    ['class' => 'container'],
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
                    Block::SECTION,
                    [
                        'id' => 'features',
                        'class' => 'py-5',
                    ],
                    '<h2>Features</h2>',
                ],
                <<<HTML
                <section class="py-5" id="features">
                <h2>Features</h2>
                </section>
                HTML,
            ],
            [
                [
                    Lists::UL,
                    ['class' => 'list-unstyled'],
                    '<li>One</li>',
                ],
                <<<HTML
                <ul class="list-unstyled">
                <li>One</li>
                </ul>
                HTML,
            ],
            [
                [
                    Block::NAV,
                    ['aria-label' => 'Main'],
                    '<a href="/">Home</a>',
                ],
                <<<HTML
                <nav aria-label="Main">
                <a href="/">Home</a>
                </nav>
                HTML,
            ],
            [
                [
                    Block::PRE,
                    ['class' => 'code'],
                    'echo 1;',
                ],
                '<pre class="code">echo 1;</pre>',
            ],
            [
                [
                    Block::TEXT_AREA,
                    [
                        'name' => 'body',
                        'rows' => 3,
                    ],
                    'Text',
                ],
                '<textarea name="body" rows="3">Text</textarea>',
            ],
            [
                [
                    TableTag::TABLE,
                    ['class' => 'table table-sm'],
                    '<tr><td>1</td></tr>',
                ],
                <<<HTML
                <table class="table table-sm">
                <tr><td>1</td></tr>
                </table>
                HTML,
            ],
            [
                [
                    Block::FORM,
                    [
                        'action' => '/login',
                        'method' => 'post',
                    ],
                    '<input name="user">',
                ],
                <<<HTML
                <form action="/login" method="post">
                <input name="user">
                </form>
                HTML,
            ],
        ];
    }

    /**
     * Pairs of complete block elements rendered by `Html::element()`: plain, encoded and empty content, and the `pre`
     * and `textarea` tags with and without a leading line break.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function htmlElement(): array
    {
        return [
            [
                [
                    Block::DIV,
                    'Content',
                    ['class' => 'card-body'],
                    false,
                ],
                <<<HTML
                <div class="card-body">
                Content
                </div>
                HTML,
            ],
            [
                [
                    Block::P,
                    'Fish & Chips <b>',
                    ['class' => 'lead'],
                    true,
                ],
                <<<HTML
                <p class="lead">
                Fish &amp; Chips &lt;b&gt;
                </p>
                HTML,
            ],
            [
                [
                    Block::H2,
                    'Title',
                    ['id' => 'title'],
                    false,
                ],
                <<<HTML
                <h2 id="title">
                Title
                </h2>
                HTML,
            ],
            [
                [
                    Block::DIV,
                    '',
                    ['class' => 'spacer'],
                    false,
                ],
                <<<HTML
                <div class="spacer">
                </div>
                HTML,
            ],
            [
                [
                    Block::PRE,
                    <<<HTML

                    line
                    HTML,
                    ['class' => 'code'],
                    false,
                ],
                <<<HTML
                <pre class="code">

                line</pre>
                HTML,
            ],
            [
                [
                    Block::TEXT_AREA,
                    "\r\nline",
                    ['name' => 'notes'],
                    false,
                ],
                "<textarea name=\"notes\">\n\r\nline</textarea>",
            ],
            [
                [
                    Block::PRE,
                    'plain',
                    [],
                    true,
                ],
                '<pre>plain</pre>',
            ],
            [
                [
                    Lists::LI,
                    'Item',
                    [
                        'class' => 'list-group-item',
                        'data' => ['id' => 3],
                    ],
                    false,
                ],
                <<<HTML
                <li class="list-group-item" data-id="3">
                Item
                </li>
                HTML,
            ],
        ];
    }

    /**
     * Pairs of inline elements rendered by `Html::inline()`, with plain, encoded and multibyte content.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function htmlInline(): array
    {
        return [
            [
                [
                    Inline::A,
                    'Home',
                    [
                        'href' => '/',
                        'class' => 'nav-link active',
                    ],
                    false,
                ],
                '<a class="nav-link active" href="/">Home</a>',
            ],
            [
                [
                    Inline::SPAN,
                    '3',
                    ['class' => 'badge'],
                    false,
                ],
                '<span class="badge">3</span>',
            ],
            [
                [
                    Inline::STRONG,
                    'Tom & Jerry',
                    [],
                    true,
                ],
                '<strong>Tom &amp; Jerry</strong>',
            ],
            [
                [
                    Inline::LABEL,
                    'Email',
                    [
                        'for' => 'email',
                        'class' => 'form-label',
                    ],
                    false,
                ],
                '<label class="form-label" for="email">Email</label>',
            ],
            [
                [
                    Inline::CODE,
                    '<?php',
                    [],
                    true,
                ],
                '<code>&lt;?php</code>',
            ],
            [
                [
                    Inline::BUTTON,
                    'Save',
                    [
                        'type' => 'submit',
                        'class' => 'btn btn-primary',
                        'disabled' => true,
                    ],
                    false,
                ],
                '<button class="btn btn-primary" type="submit" disabled>Save</button>',
            ],
            [
                [
                    Inline::SMALL,
                    'Café',
                    ['class' => 'text-muted'],
                    true,
                ],
                '<small class="text-muted">Café</small>',
            ],
            [
                [
                    Inline::TIME,
                    '10 December',
                    ['datetime' => '2026-12-10'],
                    false,
                ],
                '<time datetime="2026-12-10">10 December</time>',
            ],
        ];
    }

    /**
     * Pairs of void and metadata elements rendered by `Html::void()`, with numeric, boolean, encoded, `class` array
     * and `data` array attributes.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function htmlVoid(): array
    {
        return [
            [
                [
                    Voids::IMG,
                    [
                        'src' => '/logo.svg',
                        'alt' => 'Logo',
                        'width' => 120,
                        'height' => 40,
                    ],
                ],
                '<img src="/logo.svg" alt="Logo" width="120" height="40">',
            ],
            [
                [
                    Voids::INPUT,
                    [
                        'type' => 'email',
                        'name' => 'email',
                        'id' => 'email',
                        'required' => true,
                    ],
                ],
                '<input id="email" name="email" type="email" required>',
            ],
            [
                [
                    Voids::BR,
                    [],
                ],
                '<br>',
            ],
            [
                [
                    Voids::HR,
                    ['class' => 'my-4'],
                ],
                '<hr class="my-4">',
            ],
            [
                [
                    MetadataVoid::META,
                    [
                        'name' => 'description',
                        'content' => "A page & 'more'",
                    ],
                ],
                '<meta name="description" content="A page &amp; &apos;more&apos;">',
            ],
            [
                [
                    MetadataVoid::LINK,
                    [
                        'rel' => 'stylesheet',
                        'href' => '/app.css',
                    ],
                ],
                '<link href="/app.css" rel="stylesheet">',
            ],
            [
                [
                    Voids::SOURCE,
                    [
                        'src' => '/video.webm',
                        'type' => 'video/webm',
                    ],
                ],
                '<source type="video/webm" src="/video.webm">',
            ],
            [
                [
                    Voids::IMG,
                    [
                        'class' => [
                            'avatar',
                            'rounded',
                        ],
                        'data' => ['user' => 42],
                    ],
                ],
                '<img class="avatar rounded" data-user="42">',
            ],
        ];
    }

    /**
     * Renders block elements with `Html::begin()`, their content and `Html::end()`.
     *
     * @param list<mixed> $batch Inputs of `html-begin-end` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    public static function renderHtmlBeginEnd(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{BackedEnum, mixed[], string} $item
             */
            [$tag, $attributes, $content] = $item;

            $results[] = Html::begin($tag, $attributes) . $content . Html::end($tag);
        }

        return $results;
    }

    /**
     * Renders complete block elements with `Html::element()`.
     *
     * @param list<mixed> $batch Inputs of `html-element` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    public static function renderHtmlElements(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{BackedEnum, string, mixed[], bool} $item
             */
            [$tag, $content, $attributes, $encode] = $item;

            $results[] = Html::element($tag, $content, $attributes, $encode);
        }

        return $results;
    }

    /**
     * Renders inline elements with `Html::inline()`.
     *
     * @param list<mixed> $batch Inputs of `html-inline` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    public static function renderHtmlInline(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{BackedEnum, string, mixed[], bool} $item
             */
            [$tag, $content, $attributes, $encode] = $item;

            $results[] = Html::inline($tag, $content, $attributes, $encode);
        }

        return $results;
    }

    /**
     * Renders void elements with `Html::void()`.
     *
     * @param list<mixed> $batch Inputs of `html-void` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    public static function renderHtmlVoid(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{BackedEnum, mixed[]} $item
             */
            [$tag, $attributes] = $item;

            $results[] = Html::void($tag, $attributes);
        }

        return $results;
    }
}
