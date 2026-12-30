<?php

declare(strict_types=1);

namespace uiawesome\html\core\base;

use ArgumentCountError;
use InvalidArgumentException;
use LogicException;
use Override;
use ReflectionProperty;
use uiawesome\html\core\contracts\RenderableInterface;
use uiawesome\html\core\event\{HasAfterRun, HasBeforeRun};
use uiawesome\html\core\exception\Message;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\helper\Attributes;
use uiawesome\theme\{Theme, ThemeableInterface};
use UnitEnum;

use function array_diff_key;
use function array_key_exists;
use function array_key_last;
use function class_exists;
use function explode;
use function func_num_args;
use function is_array;
use function str_ends_with;

/**
 * Provides the base implementation for fluent HTML tag objects.
 *
 * Uses lifecycle hooks, class-level defaults, and themes. A tag takes its theme when it renders: the class-level defaults
 * come first, then the theme, then what the caller set, whatever the order of the calls.
 */
abstract class BaseTag implements RenderableInterface, ThemeableInterface
{
    use HasAfterRun;
    use HasAttributes;
    use HasBeforeRun;

    /**
     * Theme that answers for the parts, or `null` when the tag has none.
     */
    protected Theme|null $theme = null;
    /**
     * Parts that the tag represents, in order, or an empty array when it has them already.
     *
     * @phpstan-var array<UnitEnum>
     */
    protected array $themeParts = [];

    /**
     * Initializes a new tag instance.
     */
    final public function __construct() {}

    /**
     * Returns the rendered tag string.
     *
     * @return string Rendered HTML tag string.
     */
    #[Override]
    public function __toString(): string
    {
        return $this->render();
    }

    /**
     * Renders the core HTML output for the tag.
     *
     * Must be implemented by concrete subclasses to generate the tag's HTML representation.
     *
     * @return string Rendered HTML tag string.
     */
    abstract protected function run(): string;

    /**
     * Renders the tag with its theme and the lifecycle hooks.
     *
     * @throws InvalidArgumentException if a recipe sets the `style` attribute or an event handler on the tag.
     * @throws LogicException if a recipe is for another component, or if it returns one of another class.
     *
     * @return string Rendered HTML tag string, or empty string if rendering is skipped.
     */
    #[Override]
    final public function render(): string
    {
        $tag = $this->theme === null ? $this : $this->withTheme();

        if ($tag->beforeRun() === false) {
            return '';
        }

        return $tag->afterRun($tag->run());
    }

    /**
     * Creates a tag with its class-level defaults.
     *
     * Each later call of a setter or of {@see BaseTag::theme()} builds on those defaults.
     *
     * @throws ArgumentCountError if arguments are passed.
     *
     * @return static New tag configured by {@see BaseTag::loadDefault()}.
     */
    public static function tag(): static
    {
        if (func_num_args() !== 0) {
            throw new ArgumentCountError(
                Message::TAG_TAKES_NO_ARGUMENTS->getMessage(static::class),
            );
        }

        /**
         * On an abstract class, PHP reports that it cannot be instantiated.
         *
         * @phpstan-ignore new.staticInAbstractClassStaticMethod
         */
        return new static()->loadDefault();
    }

    /**
     * Sets the theme and the parts that this tag represents, in place of the ones set before.
     *
     * The answers apply when the tag renders. They replace the class-level defaults, and what the caller sets wins over
     * them, before or after this call: classes accumulate, and `null` removes an attribute of the theme. A recipe sees
     * the tag as the caller left it.
     *
     * @param Theme $theme Theme that answers for the parts.
     * @param UnitEnum ...$parts Parts that the tag represents, in order.
     *
     * @return static New instance with the theme.
     */
    public function theme(Theme $theme, UnitEnum ...$parts): static
    {
        $new = clone $this;
        $new->theme = $theme;
        $new->themeParts = $parts;

        return $new;
    }

    /**
     * Indicates whether a theme can set an attribute: the tag lacks it, or has the class-level default.
     *
     * @param string $name Attribute name.
     *
     * @return bool `false` for an attribute that the caller sets.
     */
    protected function isOpenToTheme(string $name): bool
    {
        return isset($this->attributes[$name]) === false
            || $this->attributes[$name] === (static::tag()->attributes[$name] ?? null);
    }

    /**
     * Returns this tag with its class-level defaults.
     *
     * Runs once, on a new instance that nothing else references. Override it to call the setters of the tag, starting
     * from `parent::loadDefault()` to keep the inherited defaults.
     *
     * @return static Tag with its defaults.
     */
    protected function loadDefault(): static
    {
        return $this;
    }

    /**
     * Returns this tag with the answers of its theme.
     *
     * @throws InvalidArgumentException if a recipe sets the `style` attribute or an event handler on the tag.
     * @throws LogicException if a recipe is for another component, or if it returns one of another class.
     *
     * @return static Themed tag, or the same instance when it has no parts to ask for.
     */
    protected function withTheme(): static
    {
        if ($this->theme === null || $this->themeParts === []) {
            return $this;
        }

        $new = clone $this;
        $new->attributes = $this->fillAttributes($this->theme->attributes($this->themeParts));
        $new->themeParts = [];

        $configured = $this->theme->configure($new, ...$this->themeParts);

        if ($configured !== $new) {
            $configured->attributes = $this->fillAttributes($configured->attributes);

            $this->keepSettings($configured);
        }

        return $configured;
    }

    /**
     * Returns the attributes of this tag, with those of the theme where the caller sets none.
     *
     * @param array $values Attributes of the theme.
     *
     * @return array HTML attributes. The classes of the theme come before those of the tag.
     *
     * @phpstan-param mixed[] $values
     *
     * @phpstan-return mixed[]
     */
    private function fillAttributes(array $values): array
    {
        $attributes = $this->attributes;

        foreach (array_diff_key($values, $this->removed) as $name => $value) {
            if ($name === 'class' && isset($attributes['class'])) {
                $attributes = [...$attributes, ...Attributes::merge(['class' => $value], ['class' => $attributes['class']])];
            } elseif ($this->isOpenToTheme((string) $name)) {
                $attributes[$name] = $value;
            }
        }

        return $attributes;
    }

    /**
     * Gives a configured copy the settings that the caller made on this tag, so a recipe fills only what is left.
     *
     * A setting with its default value counts as not made. Content and lists stay as the recipe left them, because it
     * receives those of the caller, and the attributes of an inner element merge as those of the tag do.
     *
     * @param self $configured Copy that the recipes returned.
     */
    private function keepSettings(self $configured): void
    {
        $defaults = (array) static::tag();

        // The array of an object has every property with a value, also the private ones of its parent classes, under
        // the name "\0Class\0name", or "\0*\0name" when it is protected. Its values are the stored ones, so they are
        // written back without the hooks of the property.
        foreach ((array) $this as $key => $value) {
            $path = explode("\0", (string) $key);
            $name = $path[array_key_last($path)];

            if ($name === 'content' || (array_key_exists($key, $defaults) && $value === $defaults[$key])) {
                continue;
            }

            $class = $path[1] ?? '';
            $property = new ReflectionProperty(class_exists($class) ? $class : $this, $name);

            if (is_array($value) === false) {
                $property->setRawValue($configured, $value);
            } elseif (str_ends_with($name, 'Attributes')) {
                $property->setRawValue(
                    $configured,
                    Attributes::merge((array) $property->getRawValue($configured), $value),
                );
            }
        }
    }
}
