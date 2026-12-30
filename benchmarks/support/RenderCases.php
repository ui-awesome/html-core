<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support;

use uiawesome\html\core\base\BaseTag;
use uiawesome\html\core\benchmarks\support\stub\{
    A,
    Container,
    Div,
    FieldInput,
    Hr,
    Img,
    Input,
    InputText,
    Label,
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
use uiawesome\html\core\interop\{Block, Inline, Lists, Voids};
use uiawesome\html\core\Markup;

use function implode;

/**
 * Cases of rendering prebuilt elements, alone and while another block is open.
 *
 * A method named after a case lists distinct inputs with the exact output each one must return, and the other methods
 * make one call for each input. {@see Corpus} for the name, the runner and the repetitions of each case.
 */
final class RenderCases
{
    /**
     * Pairs of prebuilt block, list and table elements with attributes and content, plain, encoded and raw.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function renderBlock(): array
    {
        return [
            [
                Div::tag()
                    ->class('container')
                    ->content('Plain text'),
                <<<HTML
                <div class="container">
                Plain text
                </div>
                HTML,
            ],
            [
                P::tag()
                    ->class('lead')
                    ->content('Fish & chips'),
                <<<HTML
                <p class="lead">
                Fish &amp; chips
                </p>
                HTML,
            ],
            [
                Ul::tag()
                    ->class('list-unstyled')
                    ->content(new Markup("<li>One</li>\n<li>Two</li>")),
                <<<HTML
                <ul class="list-unstyled">
                <li>One</li>
                <li>Two</li>
                </ul>
                HTML,
            ],
            [
                Li::tag()
                    ->class('list-group-item active')
                    ->addAriaAttribute('current', 'true')
                    ->content('Active'),
                <<<HTML
                <li class="list-group-item active" aria-current="true">
                Active
                </li>
                HTML,
            ],
            [
                Td::tag()
                    ->addAttribute('colspan', 2)
                    ->content('Total'),
                <<<HTML
                <td colspan="2">
                Total
                </td>
                HTML,
            ],
            [
                Container::tag()
                    ->id('page')
                    ->content(new Markup('<main>Page</main>')),
                <<<HTML
                <div class="container" id="page">
                <main>Page</main>
                </div>
                HTML,
            ],
            [
                Div::tag(),
                <<<HTML
                <div>
                </div>
                HTML,
            ],
            [
                Div::tag()
                    ->class('card')
                    ->dataAttributes(['id' => 8, 'type' => 'product'])
                    ->ariaAttributes(['label' => 'Product 8'])
                    ->content(new Markup('<h3>Product 8</h3>')),
                <<<HTML
                <div class="card" data-id="8" data-type="product" aria-label="Product 8">
                <h3>Product 8</h3>
                </div>
                HTML,
            ],
        ];
    }

    /**
     * Pairs of a prebuilt block element opened with `begin()` and the prebuilt block elements rendered before its
     * `end()`, each of which checks the open elements to know whether it is one of them.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function renderBlockInsideBegin(): array
    {
        return [
            [
                [
                    Div::tag()->class('container'),
                    [
                        P::tag()->content('First'),
                        P::tag()->content('Second'),
                        Div::tag()
                            ->class('row')
                            ->content('Row'),
                    ],
                ],
                <<<HTML
                <div class="container">
                <p>
                First
                </p>
                <p>
                Second
                </p>
                <div class="row">
                Row
                </div>
                </div>
                HTML,
            ],
            [
                [
                    Ul::tag()->class('nav'),
                    [
                        Li::tag()->content('Home'),
                        Li::tag()->content('Docs'),
                        Li::tag()->content('Blog'),
                        Li::tag()->content('About'),
                    ],
                ],
                <<<HTML
                <ul class="nav">
                <li>
                Home
                </li>
                <li>
                Docs
                </li>
                <li>
                Blog
                </li>
                <li>
                About
                </li>
                </ul>
                HTML,
            ],
            [
                [
                    Table::tag()->class('table'),
                    [
                        Tr::tag()->content(new Markup('<td>1</td>')),
                        Tr::tag()->content(new Markup('<td>2</td>')),
                        Tr::tag()->content(new Markup('<td>3</td>')),
                    ],
                ],
                <<<HTML
                <table class="table">
                <tr>
                <td>1</td>
                </tr>
                <tr>
                <td>2</td>
                </tr>
                <tr>
                <td>3</td>
                </tr>
                </table>
                HTML,
            ],
            [
                [
                    Div::tag()->class('card'),
                    [
                        Div::tag()
                            ->class('card-body')
                            ->content('Body'),
                        Div::tag()
                            ->class('card-footer')
                            ->content('Footer'),
                    ],
                ],
                <<<HTML
                <div class="card">
                <div class="card-body">
                Body
                </div>
                <div class="card-footer">
                Footer
                </div>
                </div>
                HTML,
            ],
        ];
    }

    /**
     * Pairs of prebuilt block, list and table elements without attributes: empty, with text and with raw HTML.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function renderBlockPlain(): array
    {
        return [
            [
                Div::tag(),
                <<<HTML
                <div>
                </div>
                HTML,
            ],
            [
                Div::tag()->content('Plain text'),
                <<<HTML
                <div>
                Plain text
                </div>
                HTML,
            ],
            [
                P::tag()->content('Fish & chips'),
                <<<HTML
                <p>
                Fish &amp; chips
                </p>
                HTML,
            ],
            [
                Ul::tag()->content(new Markup("<li>One</li>\n<li>Two</li>")),
                <<<HTML
                <ul>
                <li>One</li>
                <li>Two</li>
                </ul>
                HTML,
            ],
            [
                Li::tag()->content('Item'),
                <<<HTML
                <li>
                Item
                </li>
                HTML,
            ],
            [
                Table::tag()->content(new Markup('<tr><td>1</td></tr>')),
                <<<HTML
                <table>
                <tr><td>1</td></tr>
                </table>
                HTML,
            ],
            [
                Tr::tag()->content(new Markup('<td>1</td>')),
                <<<HTML
                <tr>
                <td>1</td>
                </tr>
                HTML,
            ],
            [
                Td::tag()->content('Total'),
                <<<HTML
                <td>
                Total
                </td>
                HTML,
            ],
        ];
    }

    /**
     * Renders prebuilt elements.
     *
     * @param list<mixed> $batch Inputs of `render` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    public static function renderElements(array $batch): array
    {
        $results = [];

        foreach ($batch as $element) {
            /**
             * @var BaseTag $element
             */
            $results[] = $element->render();
        }

        return $results;
    }

    /**
     * Pairs of prebuilt inline elements whose prefix and suffix take every path of the element builder: no tag, an
     * inline tag, a void tag and a block tag.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function renderInline(): array
    {
        return [
            [
                Span::tag()
                    ->class('badge')
                    ->content('New'),
                '<span class="badge">New</span>',
            ],
            [
                Span::tag()
                    ->content('Plain')
                    ->prefix('Before')
                    ->suffix('After'),
                <<<HTML
                Before
                <span>Plain</span>
                After
                HTML,
            ],
            [
                A::tag()
                    ->href('/')
                    ->content('Home')
                    ->prefixTag(Inline::I)
                    ->prefixClass('bi bi-house'),
                <<<HTML
                <i class="bi bi-house"></i>
                <a href="/">Home</a>
                HTML,
            ],
            [
                Label::tag()
                    ->for('email')
                    ->content('Email')
                    ->suffix('*')
                    ->suffixTag(Inline::SPAN)
                    ->suffixClass('text-danger'),
                <<<HTML
                <label for="email">Email</label>
                <span class="text-danger">*</span>
                HTML,
            ],
            [
                Span::tag()
                    ->content('Avatar')
                    ->prefixTag(Voids::IMG)
                    ->prefixAttributes(['src' => '/a.png', 'alt' => 'A', 'class' => 'avatar']),
                <<<HTML
                <img class="avatar" src="/a.png" alt="A">
                <span>Avatar</span>
                HTML,
            ],
            [
                Span::tag()
                    ->content('Help')
                    ->suffix('More help')
                    ->suffixTag(Block::DIV)
                    ->suffixClass('form-text'),
                <<<HTML
                <span>Help</span>
                <div class="form-text">
                More help
                </div>
                HTML,
            ],
            [
                A::tag()
                    ->href('/cart')
                    ->class('btn btn-outline-dark')
                    ->content('Cart')
                    ->prefix(new Markup('<i class="bi bi-cart"></i>'))
                    ->suffix('3')
                    ->suffixTag(Inline::SPAN)
                    ->suffixClass('badge bg-dark')
                    ->template('{prefix} {tag} {suffix}'),
                '<i class="bi bi-cart"></i> <a class="btn btn-outline-dark" href="/cart">Cart</a>'
                . ' <span class="badge bg-dark">3</span>',
            ],
            [
                Span::tag()->content('Ünïcödé text'),
                '<span>Ünïcödé text</span>',
            ],
        ];
    }

    /**
     * Pairs of prebuilt input elements: typed by a setter and by class-level defaults, with label prefix and output
     * suffix, and a form field with extra token values.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function renderInput(): array
    {
        return [
            [
                Input::tag()
                    ->type('checkbox')
                    ->name('remember')
                    ->id('remember')
                    ->value(1),
                '<input id="remember" name="remember" type="checkbox" value="1">',
            ],
            [
                InputText::tag()->id('q')->name('q')->placeholder('Search'),
                '<input id="q" name="q" type="text" placeholder="Search">',
            ],
            [
                InputText::tag()
                    ->id('city')
                    ->name('city')
                    ->value('Lyon')
                    ->prefix('City')
                    ->prefixTag(Inline::LABEL)
                    ->prefixAttributes(['for' => 'city']),
                <<<HTML
                <label for="city">City</label>
                <input id="city" name="city" type="text" value="Lyon">
                HTML,
            ],
            [
                Input::tag()
                    ->type('range')
                    ->name('volume')
                    ->addAttribute('min', 0)
                    ->addAttribute('max', 10)
                    ->suffix('10')
                    ->suffixTag(Inline::OUTPUT),
                <<<HTML
                <input name="volume" type="range" min="0" max="10">
                <output>10</output>
                HTML,
            ],
            [
                Input::tag()
                    ->type('submit')
                    ->value('Save')
                    ->class('btn btn-primary')
                    ->disabled(true),
                '<input class="btn btn-primary" type="submit" value="Save" disabled>',
            ],
            [
                FieldInput::tag()
                    ->id('age')
                    ->name('age')
                    ->type('number')
                    ->label('Age')
                    ->error('Must be 18 or older.'),
                <<<HTML
                <label for="age">Age</label>
                <input id="age" name="age" type="number">
                <span class="invalid-feedback">Must be 18 or older.</span>
                HTML,
            ],
        ];
    }

    /**
     * Opens a block element with `begin()`, renders its children, one per line, and closes it with `end()`.
     *
     * @param list<mixed> $batch Inputs of `render-inside-begin` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    public static function renderInsideBegin(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{BaseBlock, list<BaseBlock>} $item
             */
            [$parent, $children] = $item;

            $html = $parent->begin();
            $rendered = [];

            foreach ($children as $child) {
                $rendered[] = $child->render();
            }

            $results[] = $html . implode("\n", $rendered) . $parent::end();
        }

        return $results;
    }

    /**
     * Pairs of prebuilt void elements with and without attributes.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function renderVoid(): array
    {
        return [
            [
                Img::tag()
                    ->src('/a.webp')
                    ->alt('A')
                    ->width(64)
                    ->height(64),
                '<img src="/a.webp" alt="A" width="64" height="64">',
            ],
            [
                Hr::tag(),
                '<hr>',
            ],
            [
                Hr::tag()->class('my-4 border-2'),
                '<hr class="my-4 border-2">',
            ],
            [
                Img::tag()
                    ->class('img-fluid')
                    ->src('/b.jpg')
                    ->alt('B & C')
                    ->addAttribute('loading', 'lazy'),
                '<img class="img-fluid" src="/b.jpg" alt="B &amp; C" loading="lazy">',
            ],
            [
                Img::tag()
                    ->src('/c.png')
                    ->alt('')
                    ->dataAttributes(['zoom' => '/c-large.png']),
                '<img src="/c.png" alt="" data-zoom="/c-large.png">',
            ],
            [
                Hr::tag()
                    ->role('presentation')
                    ->addAriaAttribute('hidden', 'true'),
                '<hr role="presentation" aria-hidden="true">',
            ],
        ];
    }
}
