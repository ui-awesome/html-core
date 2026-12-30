<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

use uiawesome\html\core\interop\Inline;
use uiawesome\theme\{Recipe, Theme as CoreTheme};

/**
 * Theme pack for the benchmark corpus, with the three kinds of answers: CSS classes, attributes and recipes.
 */
final class Theme
{
    /**
     * Creates the theme that answers for every {@see Part} except the card.
     *
     * @return CoreTheme Theme of the benchmark parts.
     */
    public static function create(): CoreTheme
    {
        return CoreTheme::of(Part::class, self::answer(...));
    }

    /**
     * Returns the attributes of an alert.
     *
     * @param string $variant Contextual variant.
     *
     * @return array<string, string> Attributes of the alert.
     */
    private static function alert(string $variant): array
    {
        return [
            'class' => "alert alert-{$variant}",
            'role' => 'alert',
        ];
    }

    /**
     * Returns the answer for a part.
     *
     * @param Part $part Part to answer for.
     *
     * @return array<string, string>|Recipe|string|null Attributes, recipe or CSS classes, or `null` for no answer.
     */
    private static function answer(Part $part): array|Recipe|string|null
    {
        return match ($part) {
            Part::ALERT_DANGER => self::alert('danger'),
            Part::ALERT_DISMISSIBLE => new Recipe(
                Alert::class,
                'alert-dismissible',
                static fn(Alert $alert): Alert => $alert->dismissible(true),
            ),
            Part::ALERT_PRIMARY => self::alert('primary'),
            Part::ALERT_SUCCESS => self::alert('success'),
            Part::ALERT_WARNING => self::alert('warning'),
            Part::BADGE_DARK => 'badge text-bg-dark',
            Part::BADGE_INFO => 'badge text-bg-info',
            Part::BADGE_LIGHT => 'badge text-bg-light',
            Part::BADGE_PILL => 'rounded-pill',
            Part::BADGE_PRIMARY => 'badge text-bg-primary',
            Part::BADGE_SECONDARY => 'badge text-bg-secondary',
            Part::BUTTON_ACTIVE => [
                'class' => 'active',
                'aria-pressed' => 'true',
            ],
            Part::BUTTON_LARGE => 'btn-lg',
            Part::BUTTON_OUTLINE_DANGER => self::button('outline-danger'),
            Part::BUTTON_OUTLINE_PRIMARY => self::button('outline-primary'),
            Part::BUTTON_SMALL => 'btn-sm',
            Part::BUTTON_SUCCESS => self::button('success'),
            Part::CARD => null,
            Part::CONTROL_INVALID => [
                'class' => 'is-invalid',
                'aria-invalid' => 'true',
            ],
            Part::CONTROL_SMALL => 'form-control-sm',
            Part::CONTROL_TEXT => new Recipe(
                InputText::class,
                'form-control',
                static fn(InputText $input): InputText => $input
                    ->prefixTag(Inline::LABEL)
                    ->prefixClass('form-label'),
            ),
            Part::TABLE => 'table align-middle',
            Part::TABLE_CELL_NUMERIC => 'text-end',
            Part::TABLE_STRIPED => 'table-striped',
            Part::TOOLBAR => [
                'class' => 'd-flex gap-2',
                'role' => 'toolbar',
            ],
        };
    }

    /**
     * Returns the attributes of a button link.
     *
     * @param string $variant Contextual variant.
     *
     * @return array<string, string> Attributes of the button link.
     */
    private static function button(string $variant): array
    {
        return [
            'class' => "btn btn-{$variant}",
            'role' => 'button',
        ];
    }
}
