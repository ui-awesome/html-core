<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\mixin;

use Closure;
use uiawesome\html\core\tests\support\stub\{Part, TagInline};
use uiawesome\theme\{Recipe, Theme};

/**
 * Data provider for {@see \uiawesome\html\core\tests\mixin\HasAttributesTest} test cases.
 */
final class HasAttributesProvider
{
    /**
     * Ways to set an attribute twice, as a group and under its full name, with the rendered attributes.
     *
     * @phpstan-return array<string, array{Closure(TagInline): TagInline, string}>
     */
    public static function lastValue(): array
    {
        $theme = Theme::compose()
            ->with(Part::TABLE, ['aria-label' => 'theme'])
            ->with(
                Part::DROPDOWN,
                new Recipe(
                    TagInline::class,
                    [],
                    static fn(TagInline $tag): TagInline => $tag->attributes(['aria' => ['label' => 'recipe']]),
                ),
            );

        return [
            'aria group after a setter' => [
                static fn(TagInline $tag): TagInline => $tag
                    ->addAriaAttribute('label', 'default')
                    ->attributes(['aria' => ['label' => 'caller']]),
                ' aria-label="caller"',
            ],
            'aria group that removes' => [
                static fn(TagInline $tag): TagInline => $tag
                    ->addAriaAttribute('label', 'default')
                    ->addAttribute('aria', ['label' => null]),
                '',
            ],
            'aria setter after a group' => [
                static fn(TagInline $tag): TagInline => $tag
                    ->attributes(['aria' => ['label' => 'default']])
                    ->ariaAttributes(['label' => 'caller']),
                ' aria-label="caller"',
            ],
            'data group after a setter' => [
                static fn(TagInline $tag): TagInline => $tag
                    ->dataAttributes(['id' => 1, 'size' => 2])
                    ->attributes(['data' => ['id' => 3]]),
                ' data-id="3" data-size="2"',
            ],
            'data setter after a group' => [
                static fn(TagInline $tag): TagInline => $tag
                    ->replaceAttributes(['data' => ['id' => 1]])
                    ->addDataAttribute('id', 2),
                ' data-id="2"',
            ],
            'event group after a setter' => [
                static fn(TagInline $tag): TagInline => $tag
                    ->addEvent('click', 'first()')
                    ->attributes(['on' => ['click' => 'second()']]),
                ' onclick="second()"',
            ],
            'recipe after a setter' => [
                static fn(TagInline $tag): TagInline => $tag
                    ->addAriaAttribute('label', 'default')
                    ->theme($theme, Part::DROPDOWN),
                ' aria-label="default"',
            ],
            'theme after a group' => [
                static fn(TagInline $tag): TagInline => $tag
                    ->attributes(['aria' => ['label' => 'default']])
                    ->theme($theme, Part::TABLE),
                ' aria-label="default"',
            ],
            'theme before a group' => [
                static fn(TagInline $tag): TagInline => $tag
                    ->theme($theme, Part::TABLE)
                    ->attributes(['aria' => ['label' => 'caller']]),
                ' aria-label="caller"',
            ],
        ];
    }
}
