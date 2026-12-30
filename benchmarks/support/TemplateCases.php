<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support;

use Error;
use uiawesome\html\core\benchmarks\support\stub\{
    A,
    FieldInput,
    Input,
    InputText,
    Label,
    Span,
};
use uiawesome\html\core\interop\{Inline, Lists};

/**
 * Cases of templates of inline and input elements.
 *
 * A method named after a case lists distinct inputs with the exact output each one must return, and the other methods
 * make one call for each input. {@see Corpus} for the name, the runner and the repetitions of each case.
 */
final class TemplateCases
{
    /**
     * Pairs of prebuilt inline and input elements with a custom template and no prefix, suffix or extra token values.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function templateCustom(): array
    {
        return [
            [
                Span::tag()
                    ->class('badge')
                    ->content('New')
                    ->template('<li>{tag}</li>'),
                '<li><span class="badge">New</span></li>',
            ],
            [
                A::tag()
                    ->href('/docs')
                    ->content('Docs')
                    ->template('{tag}'),
                '<a href="/docs">Docs</a>',
            ],
            [
                Label::tag()
                    ->for('email')
                    ->content('Email')
                    ->template("<div class=\"mb-3\">\n{tag}\n</div>"),
                <<<HTML
                <div class="mb-3">
                <label for="email">Email</label>
                </div>
                HTML,
            ],
            [
                Span::tag()
                    ->content('Literal')
                    ->template('{prefix}\n{tag}\n{suffix}'),
                '<span>Literal</span>',
            ],
            [
                InputText::tag()
                    ->id('q')
                    ->name('q')
                    ->template('<div class="input-group">{tag}</div>'),
                '<div class="input-group"><input id="q" name="q" type="text"></div>',
            ],
            [
                Input::tag()
                    ->type('checkbox')
                    ->id('remember')
                    ->template("{tag}\n{suffix}"),
                '<input id="remember" type="checkbox">',
            ],
        ];
    }

    /**
     * Pairs of prebuilt form fields with the default input template set explicitly, so that only their extra token
     * values, all of them empty, keep them on the template path.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function templateDefaultTokenValues(): array
    {
        $template = "{prefix}\n{tag}\n{suffix}";

        return [
            [
                FieldInput::tag()
                    ->id('q')
                    ->name('q')
                    ->type('search')
                    ->template($template),
                '<input id="q" name="q" type="search">',
            ],
            [
                FieldInput::tag()
                    ->id('email')
                    ->name('email')
                    ->type('email')
                    ->class('form-control')
                    ->template($template),
                '<input class="form-control" id="email" name="email" type="email">',
            ],
            [
                FieldInput::tag()
                    ->id('age')
                    ->name('age')
                    ->type('number')
                    ->template($template),
                '<input id="age" name="age" type="number">',
            ],
            [
                FieldInput::tag()
                    ->id('remember')
                    ->name('remember')
                    ->type('checkbox')
                    ->template($template),
                '<input id="remember" name="remember" type="checkbox">',
            ],
        ];
    }

    /**
     * Pairs of prebuilt inline and input elements with the default template and a prefix or a suffix, plain or tagged.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function templatePrefixSuffix(): array
    {
        return [
            [
                Span::tag()
                    ->content('Total')
                    ->prefix('Sum:'),
                <<<HTML
                Sum:
                <span>Total</span>
                HTML,
            ],
            [
                Span::tag()
                    ->content('Price')
                    ->suffix('EUR'),
                <<<HTML
                <span>Price</span>
                EUR
                HTML,
            ],
            [
                A::tag()
                    ->href('/settings')
                    ->content('Settings')
                    ->prefixTag(Inline::I)
                    ->prefixClass('bi bi-gear'),
                <<<HTML
                <i class="bi bi-gear"></i>
                <a href="/settings">Settings</a>
                HTML,
            ],
            [
                Label::tag()
                    ->for('name')
                    ->content('Name')
                    ->suffix('*')
                    ->suffixTag(Inline::SPAN)
                    ->suffixClass('required'),
                <<<HTML
                <label for="name">Name</label>
                <span class="required">*</span>
                HTML,
            ],
            [
                InputText::tag()
                    ->id('zip')
                    ->prefix('ZIP')
                    ->prefixTag(Inline::LABEL)
                    ->prefixAttributes(['for' => 'zip']),
                <<<HTML
                <label for="zip">ZIP</label>
                <input id="zip" type="text">
                HTML,
            ],
            [
                Input::tag()
                    ->type('range')
                    ->name('level')
                    ->suffix('5')
                    ->suffixTag(Inline::OUTPUT),
                <<<HTML
                <input name="level" type="range">
                <output>5</output>
                HTML,
            ],
        ];
    }

    /**
     * Pairs of prebuilt form fields whose label, hint and error reach the template as extra token values.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function templateTokenValues(): array
    {
        return [
            [
                FieldInput::tag()
                    ->id('email')
                    ->name('email')
                    ->type('email')
                    ->class('form-control')
                    ->label('Email')
                    ->hint('We never share it.'),
                <<<HTML
                <label for="email">Email</label>
                <input class="form-control" id="email" name="email" type="email">
                <small class="form-text">We never share it.</small>
                HTML,
            ],
            [
                FieldInput::tag()
                    ->id('password')
                    ->name('password')
                    ->type('password')
                    ->label('Password')
                    ->error('Too short & weak.'),
                <<<HTML
                <label for="password">Password</label>
                <input id="password" name="password" type="password">
                <span class="invalid-feedback">Too short &amp; weak.</span>
                HTML,
            ],
            [
                FieldInput::tag()->id('q')->name('q')->type('search'),
                '<input id="q" name="q" type="search">',
            ],
            [
                FieldInput::tag()
                    ->id('amount')
                    ->name('amount')
                    ->type('number')
                    ->label('Amount')
                    ->prefix('$')
                    ->suffix('.00')
                    ->hint('Two decimals.')
                    ->error('Required.'),
                <<<HTML
                <label for="amount">Amount</label>
                $<input id="amount" name="amount" type="number">.00
                <small class="form-text">Two decimals.</small>
                <span class="invalid-feedback">Required.</span>
                HTML,
            ],
            [
                FieldInput::tag()
                    ->id('name')
                    ->name('name')
                    ->type('text')
                    ->label('Name')
                    ->template("<div class=\"mb-3\">\n{label}\n{tag}\n{error}\n</div>")
                    ->error('Required.'),
                <<<HTML
                <div class="mb-3">
                <label for="name">Name</label>
                <input id="name" name="name" type="text">
                <span class="invalid-feedback">Required.</span>
                </div>
                HTML,
            ],
            [
                FieldInput::tag()
                    ->id('nom')
                    ->name('nom')
                    ->type('text')
                    ->label('Prénom')
                    ->hint('Tel qu’il apparaît.'),
                <<<HTML
                <label for="nom">Prénom</label>
                <input id="nom" name="nom" type="text">
                <small class="form-text">Tel qu’il apparaît.</small>
                HTML,
            ],
        ];
    }

    /**
     * Pairs of prebuilt inline and input elements rendered through the default template, custom templates, literal
     * `\n` separators, CRLF line breaks, empty lines and an unknown token.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function templateVariations(): array
    {
        return [
            [
                Span::tag()
                    ->content('Default')
                    ->prefix('P')
                    ->suffix('S'),
                <<<HTML
                P
                <span>Default</span>
                S
                HTML,
            ],
            [
                Span::tag()
                    ->content('Only tag')
                    ->prefix('P')
                    ->suffix('S')
                    ->template('{tag}'),
                '<span>Only tag</span>',
            ],
            [
                Span::tag()
                    ->content('Inline')
                    ->prefix('[')
                    ->suffix(']')
                    ->template('{prefix}{tag}{suffix}'),
                '[<span>Inline</span>]',
            ],
            [
                InputText::tag()
                    ->id('amount')
                    ->prefix('$')
                    ->prefixTag(Inline::SPAN)
                    ->prefixClass('input-group-text')
                    ->suffix('.00')
                    ->suffixTag(Inline::SPAN)
                    ->suffixClass('input-group-text')
                    ->template("<div class=\"input-group\">\n{prefix}\n{tag}\n{suffix}\n</div>"),
                <<<HTML
                <div class="input-group">
                <span class="input-group-text">$</span>
                <input id="amount" type="text">
                <span class="input-group-text">.00</span>
                </div>
                HTML,
            ],
            [
                Span::tag()
                    ->content('Literal')
                    ->prefix('P')
                    ->template('{prefix}\n{tag}'),
                <<<HTML
                P
                <span>Literal</span>
                HTML,
            ],
            [
                Span::tag()
                    ->content('CRLF')
                    ->prefix('P')
                    ->suffix('S')
                    ->template("{prefix}\r\n{tag}\r\n{suffix}"),
                <<<HTML
                P
                <span>CRLF</span>
                S
                HTML,
            ],
            [
                Span::tag()
                    ->content('Empty lines')
                    ->template("{prefix}\n\n{tag}\n\n{suffix}"),
                '<span>Empty lines</span>',
            ],
            [
                A::tag()
                    ->href('/')
                    ->content('Unknown')
                    ->template('{tag} {icon}'),
                '<a href="/">Unknown</a> {icon}',
            ],
        ];
    }
}
