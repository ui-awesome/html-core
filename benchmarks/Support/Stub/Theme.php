<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support\Stub;

use UIAwesome\Html\Core\Config\{Call, ComponentContext, Cookbook, Recipe};
use UIAwesome\Html\Core\Theme\ThemeInterface;
use UIAwesome\Html\Interop\Inline;

/**
 * Theme for the benchmark corpus that builds its recipes on every call, from the component, qualifiers and states of
 * the context, as design-system themes do.
 */
final readonly class Theme implements ThemeInterface
{
    /**
     * Theme identifier, also the prefix of every recipe name.
     */
    private const string NAME = 'bench';

    /**
     * Returns the theme identifier.
     *
     * @return string Theme identifier.
     */
    public function getName(): string
    {
        return self::NAME;
    }

    /**
     * Returns the recipes of the component of the context, in the order in which they apply.
     *
     * @param ComponentContext $context Semantic component context.
     *
     * @return iterable<Recipe> Recipes of the component, none for an unknown component.
     */
    public function getRecipes(ComponentContext $context): iterable
    {
        yield from match ($context->component) {
            ComponentName::ALERT->value => $this->alert($context),
            ComponentName::BADGE->value => $this->badge($context),
            ComponentName::BUTTON->value => $this->button($context),
            ComponentName::FIELD_CONTROL_TEXT->value => $this->fieldControlText($context),
            ComponentName::NOTICE->value => $this->notice(),
            default => [],
        };
    }

    /**
     * Returns the base, variant and dismissible recipes of an alert.
     *
     * @param ComponentContext $context Semantic component context.
     *
     * @return list<Recipe> Recipes of the alert.
     */
    private function alert(ComponentContext $context): array
    {
        $variant = $context->variant ?? 'secondary';

        $recipes = [
            $this->recipe('alert', new Call('class', 'alert'), new Call('addAttribute', 'role', 'alert')),
            $this->recipe("alert.{$variant}", new Call('class', "alert-{$variant}")),
        ];

        if ($context->hasState(ComponentState::DISMISSIBLE)) {
            $recipes[] = $this->recipe(
                'alert.dismissible',
                new Call('class', 'alert-dismissible'),
                new Call('dismissible', true),
            );
        }

        return $recipes;
    }

    /**
     * Returns the variant and pill recipes of a badge.
     *
     * @param ComponentContext $context Semantic component context.
     *
     * @return list<Recipe> Recipes of the badge.
     */
    private function badge(ComponentContext $context): array
    {
        $variant = $context->variant ?? 'secondary';

        $recipes = [$this->recipe("badge.{$variant}", new Call('class', "badge text-bg-{$variant}"))];

        if ($context->hasState(ComponentState::PILL)) {
            $recipes[] = $this->recipe('badge.pill', new Call('class', 'rounded-pill'));
        }

        return $recipes;
    }

    /**
     * Returns the recipe of a button link, with its variant, size and active state.
     *
     * @param ComponentContext $context Semantic component context.
     *
     * @return list<Recipe> Recipe of the button link.
     */
    private function button(ComponentContext $context): array
    {
        $variant = $context->variant ?? 'primary';

        $calls = [
            new Call('class', "btn btn-{$variant}"),
            new Call('role', 'button'),
        ];

        if ($context->size !== null) {
            $calls[] = new Call('class', "btn-{$context->size}");
        }

        if ($context->hasState(ComponentState::ACTIVE)) {
            $calls[] = new Call('class', 'active');
            $calls[] = new Call('addAriaAttribute', 'pressed', 'true');
        }

        return [$this->recipe("button.{$variant}", ...$calls)];
    }

    /**
     * Returns the recipe of the text control of a form field, with its size and invalid state.
     *
     * @param ComponentContext $context Semantic component context.
     *
     * @return list<Recipe> Recipe of the text control.
     */
    private function fieldControlText(ComponentContext $context): array
    {
        $calls = [
            new Call('class', 'form-control'),
            new Call('prefixTag', Inline::LABEL),
            new Call('prefixClass', 'form-label'),
        ];

        if ($context->size !== null) {
            $calls[] = new Call('class', "form-control-{$context->size}");
        }

        if ($context->hasState(ComponentState::INVALID)) {
            $calls[] = new Call('class', 'is-invalid');
            $calls[] = new Call('addAriaAttribute', 'invalid', 'true');
        }

        return [$this->recipe('field.control.text', ...$calls)];
    }

    /**
     * Returns the recipe of a notice, whose calls target methods that only some components have.
     *
     * @return list<Recipe> Recipe of the notice.
     */
    private function notice(): array
    {
        return [
            $this->recipe(
                'notice',
                new Call('class', 'notice'),
                new Call('dismissible', true),
                new Call('href', '#notices'),
            ),
        ];
    }

    /**
     * Builds a recipe whose name carries the theme identifier.
     *
     * @param string $name Recipe name without the theme identifier.
     * @param Call ...$calls Ordered calls of the recipe.
     *
     * @return Recipe Recipe with the prefixed name.
     */
    private function recipe(string $name, Call ...$calls): Recipe
    {
        return new Recipe(self::NAME . ".{$name}", new Cookbook(...$calls));
    }
}
