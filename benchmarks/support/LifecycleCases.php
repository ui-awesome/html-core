<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support;

use ArgumentCountError;
use Closure;
use Error;
use InvalidArgumentException;
use LogicException;
use RuntimeException;
use Throwable;
use uiawesome\html\core\benchmarks\support\stub\{
    A,
    Alert,
    Div,
    Input,
    Li,
    Part,
    Theme as BenchTheme,
    Ul,
};
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\{Block, Lists};
use uiawesome\html\core\Markup;
use uiawesome\theme\Theme;

use function sprintf;

/**
 * Cases of the lifecycle hooks and the exceptions that callers can hit.
 *
 * A method named after a case lists distinct inputs with the exact output each one must return, and the other methods
 * make one call for each input. {@see Corpus} for the name, the runner and the repetitions of each case.
 */
final class LifecycleCases
{
    /**
     * Runs calls that throw, and keeps the class and message of each exception.
     *
     * @param list<mixed> $batch Inputs of `exception` cases.
     *
     * @return list<array{string, string}> Exception class and message of each call.
     */
    public static function catchExceptions(array $batch): array
    {
        $results = [];

        foreach ($batch as $call) {
            /**
             * @var Closure(): mixed $call
             */
            try {
                $call();

                $results[] = [
                    '',
                    'No exception.',
                ];
            } catch (Throwable $exception) {
                $results[] = [
                    $exception::class,
                    $exception->getMessage(),
                ];
            }
        }

        return $results;
    }

    /**
     * Pairs of prebuilt alerts rendered through the custom hooks of {@see Alert}: plain, dismissible and skipped.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function eventsCustomHooks(): array
    {
        $button = '<button class="btn-close" type="button" aria-label="Close"></button>';

        return [
            [
                Alert::tag()
                    ->class('alert alert-success')
                    ->content('Saved.'),
                <<<HTML
                <div class="alert alert-success">
                Saved.
                </div>
                HTML,
            ],
            [
                Alert::tag()
                    ->class('alert alert-danger')
                    ->addAttribute('role', 'alert')
                    ->content('Failed & retried.'),
                <<<HTML
                <div class="alert alert-danger" role="alert">
                Failed &amp; retried.
                </div>
                HTML,
            ],
            [
                Alert::tag()
                    ->class('alert alert-info')
                    ->content(new Markup('<strong>Note:</strong> read this.'))
                    ->dismissible(true),
                <<<HTML
                <div class="alert alert-info">
                <strong>Note:</strong> read this.
                {$button}
                </div>
                HTML,
            ],
            [
                Alert::tag()
                    ->class('alert alert-warning')
                    ->content('Expires soon.')
                    ->dismissible(true),
                <<<HTML
                <div class="alert alert-warning">
                Expires soon.
                {$button}
                </div>
                HTML,
            ],
            [
                Alert::tag()->class('alert alert-light'),
                '',
            ],
        ];
    }

    /**
     * Pairs of prebuilt block elements of the shapes of {@see eventsCustomHooks()}, rendered through the inherited
     * hooks.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function eventsDefaultHooks(): array
    {
        return [
            [
                Div::tag()
                    ->class('alert alert-success')
                    ->content('Saved.'),
                <<<HTML
                <div class="alert alert-success">
                Saved.
                </div>
                HTML,
            ],
            [
                Div::tag()
                    ->class('alert alert-danger')
                    ->addAttribute('role', 'alert')
                    ->content('Failed & retried.'),
                <<<HTML
                <div class="alert alert-danger" role="alert">
                Failed &amp; retried.
                </div>
                HTML,
            ],
            [
                Div::tag()
                    ->class('alert alert-info')
                    ->content(new Markup('<strong>Note:</strong> read this.')),
                <<<HTML
                <div class="alert alert-info">
                <strong>Note:</strong> read this.
                </div>
                HTML,
            ],
            [
                Div::tag()
                    ->class('alert alert-warning')
                    ->content('Expires soon.'),
                <<<HTML
                <div class="alert alert-warning">
                Expires soon.
                </div>
                HTML,
            ],
            [
                Div::tag()->class('alert alert-light'),
                <<<HTML
                <div class="alert alert-light">
                </div>
                HTML,
            ],
        ];
    }

    /**
     * Pairs of begin/end calls that throw: an `end()` without `begin()` and an `end()` of another class, which then
     * closes the open element so that the stack stays empty.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function exceptionBeginEnd(): array
    {
        $unexpected = "Unexpected '%s::end()' call, a matching 'begin()' is not found.";
        $mismatched = "Mismatched '%s::end()' call, got '%s'.";

        return [
            [
                Div::end(...),
                [
                    LogicException::class,
                    sprintf(
                        $unexpected,
                        Div::class,
                    ),
                ],
            ],
            [
                Ul::end(...),
                [
                    LogicException::class,
                    sprintf(
                        $unexpected,
                        Ul::class,
                    ),
                ],
            ],
            [
                static function (): string {
                    Div::tag()->begin();

                    try {
                        return Ul::end();
                    } finally {
                        Div::end();
                    }
                },
                [
                    RuntimeException::class,
                    sprintf(
                        $mismatched,
                        Div::class,
                        Ul::class,
                    ),
                ],
            ],
            [
                static function (): string {
                    Li::tag()
                        ->class('item')
                        ->begin();

                    try {
                        return Div::end();
                    } finally {
                        Li::end();
                    }
                },
                [
                    RuntimeException::class,
                    sprintf(
                        $mismatched,
                        Li::class,
                        Div::class,
                    ),
                ],
            ],
            [
                Alert::end(...),
                [
                    LogicException::class,
                    sprintf(
                        $unexpected,
                        Alert::class,
                    ),
                ],
            ],
        ];
    }

    /**
     * Pairs of calls that a theme or `tag()` rejects, and the exception they throw.
     *
     * @return list<array{mixed, mixed}>
     */
    public static function exceptionTheme(): array
    {
        $theme = BenchTheme::create();

        return [
            [
                BaseBlock::tag(...),
                [
                    Error::class,
                    sprintf('Cannot instantiate abstract class %s', BaseBlock::class),
                ],
            ],
            [
                static fn(): mixed => Div::tag(...[['class' => 'card']]),
                [
                    ArgumentCountError::class,
                    sprintf(
                        "'%s::tag()' takes no arguments; call the setters of the returned tag instead.",
                        Div::class,
                    ),
                ],
            ],
            [
                static fn(): mixed => $theme->apply(Div::tag(), Part::ALERT_DISMISSIBLE),
                [
                    LogicException::class,
                    sprintf(
                        "Theme recipe for '%s::ALERT_DISMISSIBLE' configures '%s'; '%s' given.",
                        Part::class,
                        Alert::class,
                        Div::class,
                    ),
                ],
            ],
            [
                static fn(): mixed => $theme->with(Part::CARD, ['style' => 'color: red']),
                [
                    InvalidArgumentException::class,
                    sprintf("Theme answer for '%s::CARD' cannot set the attribute 'style'.", Part::class),
                ],
            ],
        ];
    }
}
