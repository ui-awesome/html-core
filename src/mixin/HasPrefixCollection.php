<?php

declare(strict_types=1);

namespace uiawesome\html\core\mixin;

use Stringable;
use uiawesome\html\core\Html;
use uiawesome\html\helper\{AttributeBag, Attributes, CSSClass};
use BackedEnum;
use UnitEnum;

/**
 * Provides an immutable API for managing prefix element and its attributes.
 */
trait HasPrefixCollection
{
    /**
     * Prefix content string assigned to the element.
     */
    protected string $prefix = '';
    /**
     * HTML attributes array for the prefix element.
     *
     * @phpstan-var mixed[]
     */
    protected array $prefixAttributes = [];
    /**
     * Tag name for the prefix element, or `false` to disable.
     */
    protected BackedEnum|false $prefixTag = false;

    /**
     * Returns the prefix content string assigned to the element.
     *
     * @return string Prefix content string assigned to the element.
     */
    public function getPrefix(): string
    {
        return $this->prefix;
    }

    /**
     * Returns the value of a single HTML attribute for the prefix element attributes.
     *
     * @param string|UnitEnum $key Attribute name.
     * @param mixed $default Default value when the attribute is missing.
     * @param string $prefix Prefix to ensure (for example, `aria-`, `data-`, `on`).
     *
     * @return mixed Attribute value or default.
     */
    public function getPrefixAttribute(string|UnitEnum $key, mixed $default = null, string $prefix = ''): mixed
    {
        return AttributeBag::get($this->prefixAttributes, $key, $default, $prefix);
    }

    /**
     * Returns the `array` of HTML attributes for the prefix element.
     *
     * @return array Attributes `array` assigned to the prefix element.
     *
     * @phpstan-return mixed[]
     */
    public function getPrefixAttributes(): array
    {
        return $this->prefixAttributes;
    }

    /**
     * Returns the tag name for the prefix element.
     *
     * @return BackedEnum|false Tag name for the prefix element, or `false` to disable.
     */
    public function getPrefixTag(): BackedEnum|false
    {
        return $this->prefixTag;
    }

    /**
     * Sets the prefix content of the element, in place of the one set before.
     *
     * @param string|Stringable|UnitEnum ...$values Text, which is encoded, or elements, which render their own markup.
     *
     * @return static New instance with the updated `prefix` value.
     */
    public function prefix(string|Stringable|UnitEnum ...$values): static
    {
        $new = clone $this;
        $new->prefix = '';

        foreach ($values as $value) {
            $new->prefix .= Html::content($value);
        }

        return $new;
    }

    /**
     * Adds or updates HTML attributes of the prefix element. Classes accumulate.
     *
     * @param array $values Associative array of attribute keys and values.
     * @param string $prefix Prefix to ensure (for example, `aria-`, `data-`, `on`).
     *
     * @return static New instance with the updated `prefixAttributes` value.
     *
     * @phpstan-param mixed[] $values
     */
    public function prefixAttributes(array $values, string $prefix = ''): static
    {
        $new = clone $this;

        if ($prefix === '') {
            $new->prefixAttributes = Attributes::merge($new->prefixAttributes, $values);
        } else {
            AttributeBag::setMany($new->prefixAttributes, $values, $prefix);
        }

        return $new;
    }

    /**
     * Adds a CSS class to the prefix element attributes.
     *
     * @param string|Stringable|UnitEnum|null $value CSS class name to add.
     * @param bool $override Whether to override existing class value.
     *
     * @return static New instance with the updated `prefixAttributes` value.
     */
    public function prefixClass(string|Stringable|UnitEnum|null $value, bool $override = false): static
    {
        $new = clone $this;
        CSSClass::add($new->prefixAttributes, $value, $override);

        return $new;
    }

    /**
     * Removes a specific HTML attribute from the prefix element.
     *
     * @param string|UnitEnum $key Attribute name to remove.
     * @param string $prefix Prefix to ensure (for example, `aria-`, `data-`, `on`).
     *
     * @return static New instance without the specified prefix attribute.
     */
    public function prefixRemoveAttribute(string|UnitEnum $key, string $prefix = ''): static
    {
        $new = clone $this;
        AttributeBag::remove($new->prefixAttributes, $key, $prefix);

        return $new;
    }

    /**
     * Sets a single HTML attribute for the prefix element.
     *
     * @param string|UnitEnum $key Attribute name.
     * @param mixed $value Attribute value.
     * @param string $prefix Prefix to ensure (for example, `aria-`, `data-`, `on`).
     *
     * @return static New instance with the updated `prefixAttributes` value.
     */
    public function prefixSetAttribute(string|UnitEnum $key, mixed $value, string $prefix = ''): static
    {
        $new = clone $this;
        AttributeBag::set($new->prefixAttributes, $key, $value, $prefix);

        return $new;
    }

    /**
     * Sets the tag name for the prefix element.
     *
     * @param BackedEnum|false $value Tag name for the prefix element, or `false` to disable.
     *
     * @return static New instance with the updated `prefixTag` value.
     */
    public function prefixTag(BackedEnum|false $value = false): static
    {
        $new = clone $this;
        $new->prefixTag = $value;

        return $new;
    }
}
