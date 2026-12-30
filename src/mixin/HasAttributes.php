<?php

declare(strict_types=1);

namespace uiawesome\html\core\mixin;

use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\helper\{AttributeBag, Attributes};
use UnitEnum;

use function is_array;

/**
 * Provides an immutable API for managing HTML attributes.
 *
 * Every attribute has one key, its full name: `['aria' => ['label' => 'Close']]` sets `aria-label`, and the last value
 * wins whatever its form.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Attributes
 */
trait HasAttributes
{
    /**
     * HTML attributes of the element.
     *
     * @phpstan-var mixed[]
     */
    protected array $attributes = [];
    /**
     * Names of the attributes that the caller removed, each with `null`, so a theme does not bring them back.
     *
     * @phpstan-var array<string, null>
     */
    protected array $removed = [];

    /**
     * Adds or updates a single HTML attribute for the element. Classes accumulate.
     *
     * @param string|UnitEnum $key Attribute name.
     * @param mixed $value Attribute value. Use `null` to remove the attribute.
     *
     * @return static New instance with the updated attributes value.
     */
    public function addAttribute(string|UnitEnum $key, mixed $value): static
    {
        // Equivalent mutant: the path of the other values gives the same result, only slower.
        // @infection-ignore LogicalOrAllSubExprNegation
        if ($value === null || is_array($value) || $key === 'class' || $key === GlobalAttribute::CLASS_CSS) {
            return $this->attributes([AttributeBag::normalizeKey($key, '') => $value]);
        }

        $new = clone $this;

        AttributeBag::set($new->attributes, $key, $value);

        return $new;
    }

    /**
     * Adds or updates multiple HTML attributes for the element, as {@see Attributes::merge()} does.
     *
     * Classes accumulate, and any other value replaces the one there.
     *
     * @param mixed[] $values Associative array of attribute keys and values. Use `null` to remove an attribute.
     * @param string $prefix Prefix to ensure in every key (for example, `aria-`, `data-`, `on`).
     *
     * @return static New instance with the updated attributes value.
     */
    public function attributes(array $values, string $prefix = ''): static
    {
        $new = clone $this;

        AttributeBag::setMany($new->attributes, $values, $prefix);

        if ($prefix === '' && isset($this->attributes['class'], $values['class'])) {
            $classes = Attributes::merge(['class' => $this->attributes['class']], ['class' => $values['class']]);
            $new->attributes = [...$new->attributes, ...$classes];
        }

        foreach ($values as $key => $value) {
            // Equivalent mutant: the method ignores any other value.
            // @infection-ignore LogicalOrAllSubExprNegation
            if ($value === null || is_array($value)) {
                $new->rememberRemoved((string) $key, $value, $prefix);
            }
        }

        return $new;
    }

    /**
     * Returns the value of a single HTML attribute.
     *
     * @param string|UnitEnum $key Attribute name.
     * @param mixed $default Default value when the attribute is missing.
     *
     * @return mixed Attribute value or default.
     */
    public function getAttribute(string|UnitEnum $key, mixed $default = null): mixed
    {
        return AttributeBag::get($this->attributes, $key, $default);
    }

    /**
     * Returns the `array` of HTML attributes for the element.
     *
     * The attributes of a theme are not among them: the element takes them when it renders.
     *
     * @return mixed[] Attributes array assigned to the element.
     */
    public function getAttributes(): array
    {
        return $this->attributes;
    }

    /**
     * Removes a specific HTML attribute from the element.
     *
     * @param string|UnitEnum $key Attribute name to remove.
     *
     * @return static New instance without the specified attribute value.
     */
    public function removeAttribute(string|UnitEnum $key): static
    {
        return $this->addAttribute($key, null);
    }

    /**
     * Replaces all HTML attributes for the element. A theme still adds its own.
     *
     * @param mixed[] $values Associative array of attribute keys and values.
     *
     * @return static New instance with the replaced attributes value.
     */
    public function replaceAttributes(array $values): static
    {
        $new = clone $this;
        $new->attributes = [];
        $new->removed = [];

        return $new->attributes($values);
    }

    /**
     * Remembers an attribute that the caller sets to `null`, also inside a group such as `aria`.
     *
     * @param string|UnitEnum $key Attribute name.
     * @param mixed $value Attribute value.
     * @param string $prefix Prefix to ensure in the name.
     */
    private function rememberRemoved(string|UnitEnum $key, mixed $value, string $prefix = ''): void
    {
        $name = AttributeBag::normalizeKey($key, $prefix);

        if ($value === null) {
            $this->removed[$name] = null;
        } elseif (is_array($value) && isset(AttributeBag::GROUPS[$name])) {
            foreach ($value as $item => $itemValue) {
                $this->rememberRemoved((string) $item, $itemValue, AttributeBag::GROUPS[$name]);
            }
        }
    }
}
