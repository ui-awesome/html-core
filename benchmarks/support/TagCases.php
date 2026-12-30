<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support;

use Closure;
use uiawesome\html\core\base\BaseTag;
use uiawesome\html\core\benchmarks\support\stub\{
    A,
    Alert,
    Container,
    Div,
    FieldInput,
    Img,
    Input,
    InputText,
    Li,
    Span,
};
use uiawesome\html\core\interop\Lists;

/**
 * Cases of `tag()`: creating elements, with and without the defaults of their class.
 *
 * A method named after a case lists distinct inputs with the exact output each one must return, and the other methods
 * make one call for each input. {@see Corpus} for the name, the runner and the repetitions of each case.
 */
final class TagCases
{
    /**
     * Creates elements through `tag()`, which applies the class-level defaults through the simple factory.
     *
     * @param list<mixed> $batch Inputs of `tag-create` cases.
     *
     * @return list<array{string, mixed[]}> Class and attributes of each element.
     */
    public static function createTags(array $batch): array
    {
        $results = [];

        foreach ($batch as $class) {
            /**
             * @var class-string<A|Alert|Container|Div|FieldInput|Img|Input|InputText|Li|Span> $class
             */
            $tag = $class::tag();

            $results[] = [
                $tag::class,
                $tag->getAttributes(),
            ];
        }

        return $results;
    }

    /**
     * Creates elements with class-level defaults, configures them with setters and renders them.
     *
     * @param list<mixed> $batch Inputs of `tag-defaults` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    public static function createTagsWithDefaults(array $batch): array
    {
        $results = [];

        foreach ($batch as $create) {
            /**
             * @var Closure(): BaseTag $create
             */
            $results[] = $create()->render();
        }

        return $results;
    }

    /**
     * Pairs of element classes created through `tag()`, with and without class-level defaults, against their class and
     * attributes.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function tagCreate(): array
    {
        return [
            [
                Div::class,
                [
                    Div::class,
                    [],
                ],
            ],
            [
                Span::class,
                [
                    Span::class,
                    [],
                ],
            ],
            [
                A::class,
                [
                    A::class,
                    [],
                ],
            ],
            [
                Input::class,
                [
                    Input::class,
                    [],
                ],
            ],
            [
                InputText::class,
                [
                    InputText::class,
                    ['type' => 'text'],
                ],
            ],
            [
                Img::class,
                [
                    Img::class,
                    [],
                ],
            ],
            [
                Li::class,
                [
                    Li::class,
                    [],
                ],
            ],
            [
                Container::class,
                [
                    Container::class,
                    ['class' => 'container'],
                ],
            ],
            [
                FieldInput::class,
                [
                    FieldInput::class,
                    [],
                ],
            ],
            [
                Alert::class,
                [
                    Alert::class,
                    [],
                ],
            ],
        ];
    }

    /**
     * Pairs of the input class and the class and attributes of the element it creates.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function tagCreateInput(): array
    {
        return [
            [
                InputText::class,
                [
                    InputText::class,
                    ['type' => 'text'],
                ],
            ],
        ];
    }

    /**
     * Pairs of a class without defaults and the class and attributes of the element it creates.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function tagCreatePlain(): array
    {
        return [
            [
                Div::class,
                [
                    Div::class,
                    [],
                ],
            ],
        ];
    }

    /**
     * Pairs of closures that create an element, with or without class-level defaults, and configure it with setters.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function tagDefaults(): array
    {
        return [
            [
                static fn(): BaseTag => Div::tag()
                    ->class('card')
                    ->id('card-1')
                    ->content('Body'),
                <<<HTML
                <div class="card" id="card-1">
                Body
                </div>
                HTML,
            ],
            [
                static fn(): BaseTag => Container::tag()->class('container-fluid'),
                <<<HTML
                <div class="container container-fluid">
                </div>
                HTML,
            ],
            [
                static fn(): BaseTag => A::tag()
                    ->href('/docs')
                    ->class('nav-link')
                    ->content('Docs'),
                '<a class="nav-link" href="/docs">Docs</a>',
            ],
            [
                static fn(): BaseTag => InputText::tag()
                    ->id('name')
                    ->name('name')
                    ->placeholder('Your name')
                    ->required(true),
                '<input id="name" name="name" type="text" placeholder="Your name" required>',
            ],
            [
                static fn(): BaseTag => Span::tag()
                    ->class('badge')
                    ->content('4')
                    ->addAriaAttribute('label', 'Unread'),
                '<span class="badge" aria-label="Unread">4</span>',
            ],
            [
                static fn(): BaseTag => Img::tag()
                    ->src('/photo.webp')
                    ->alt('Photo')
                    ->width(320)
                    ->height(180),
                '<img src="/photo.webp" alt="Photo" width="320" height="180">',
            ],
            [
                static fn(): BaseTag => FieldInput::tag()
                    ->id('email')
                    ->name('email')
                    ->type('email')
                    ->label('Email')
                    ->hint('We never share it.'),
                <<<HTML
                <label for="email">Email</label>
                <input id="email" name="email" type="email">
                <small class="form-text">We never share it.</small>
                HTML,
            ],
            [
                static fn(): BaseTag => Alert::tag()
                    ->class('alert alert-info')
                    ->addAttribute('role', 'alert')
                    ->content('Saved.')
                    ->dismissible(true),
                <<<HTML
                <div class="alert alert-info" role="alert">
                Saved.
                <button class="btn-close" type="button" aria-label="Close"></button>
                </div>
                HTML,
            ],
        ];
    }
}
