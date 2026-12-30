<?php

declare(strict_types=1);

namespace uiawesome\html\core\mixin;

use Stringable;
use uiawesome\html\core\Html;
use uiawesome\html\helper\{AttributeBag, Attributes, CSSClass};
use BackedEnum;
use UnitEnum;

/**
 * Provides an immutable API for managing suffix element and its attributes.
 */
trait HasSuffixCollection
{
    /**
     * Suffix content string assigned to the element.
     */
    protected string $suffix = '';
    /**
     * HTML attributes array for the suffix element.
     *
     * @phpstan-var mixed[]
     */
    protected array $suffixAttributes = [];
    /**
     * Tag name for the suffix element, or `false` to disable.
     */
    protected BackedEnum|false $suffixTag = false;

    /**
     * Returns the suffix content string assigned to the element.
     *
     * @return string Suffix content string assigned to the element.
     */
    public function getSuffix(): string
    {
        return $this->suffix;
    }

    /**
     * Returns the value of a single HTML attribute for the suffix element attributes.
     *
     * @param string|UnitEnum $key Attribute name.
     * @param mixed $default Default value when the attribute is missing.
     * @param string $prefix Prefix to ensure (for example, `aria-`, `data-`, `on`).
     *
     * @return mixed Attribute value or default.
     */
    public function getSuffixAttribute(string|UnitEnum $key, mixed $default = null, string $prefix = ''): mixed
    {
        return AttributeBag::get($this->suffixAttributes, $key, $default, $prefix);
    }

    /**
     * Returns the `array` of HTML attributes for the suffix element.
     *
     * @return array Attributes `array` assigned to the suffix element.
     *
     * @phpstan-return mixed[]
     */
    public function getSuffixAttributes(): array
    {
        return $this->suffixAttributes;
    }

    /**
     * Returns the tag name for the suffix element.
     *
     * @return BackedEnum|false Tag name for the suffix element, or `false` to disable.
     */
    public function getSuffixTag(): BackedEnum|false
    {
        return $this->suffixTag;
    }

    /**
     * Sets the suffix content of the element, in place of the one set before.
     *
     * @param string|Stringable|UnitEnum ...$values Text, which is encoded, or elements, which render their own markup.
     *
     * @return static New instance with the updated `suffix` value.
     */
    public function suffix(string|Stringable|UnitEnum ...$values): static
    {
        $new = clone $this;
        $new->suffix = '';

        foreach ($values as $value) {
            $new->suffix .= Html::content($value);
        }

        return $new;
    }

    /**
     * Adds or updates HTML attributes of the suffix element. Classes accumulate.
     *
     * @param array $values Associative array of attribute keys and values.
     * @param string $prefix Prefix to ensure (for example, `aria-`, `data-`, `on`).
     *
     * @return static New instance with the updated `suffixAttributes` value.
     *
     * @phpstan-param mixed[] $values
     */
    public function suffixAttributes(array $values, string $prefix = ''): static
    {
        $new = clone $this;

        if ($prefix === '') {
            $new->suffixAttributes = Attributes::merge($new->suffixAttributes, $values);
        } else {
            AttributeBag::setMany($new->suffixAttributes, $values, $prefix);
        }

        return $new;
    }

    /**
     * Adds a CSS class to the suffix element attributes.
     *
     * @param string|Stringable|UnitEnum|null $value CSS class name to add.
     * @param bool $override Whether to override existing class value.
     *
     * @return static New instance with the updated `suffixAttributes` value.
     */
    public function suffixClass(string|Stringable|UnitEnum|null $value, bool $override = false): static
    {
        $new = clone $this;
        CSSClass::add($new->suffixAttributes, $value, $override);

        return $new;
    }

    /**
     * Removes a specific HTML attribute from the suffix element.
     *
     * @param string|UnitEnum $key Attribute name to remove.
     * @param string $prefix Prefix to ensure (for example, `aria-`, `data-`, `on`).
     *
     * @return static New instance without the specified suffix attribute.
     */
    public function suffixRemoveAttribute(string|UnitEnum $key, string $prefix = ''): static
    {
        $new = clone $this;
        AttributeBag::remove($new->suffixAttributes, $key, $prefix);

        return $new;
    }

    /**
     * Sets a single HTML attribute for the suffix element.
     *
     * @param string|UnitEnum $key Attribute name.
     * @param mixed $value Attribute value.
     * @param string $prefix Prefix to ensure (for example, `aria-`, `data-`, `on`).
     *
     * @return static New instance with the updated `suffixAttributes` value.
     */
    public function suffixSetAttribute(string|UnitEnum $key, mixed $value, string $prefix = ''): static
    {
        $new = clone $this;
        AttributeBag::set($new->suffixAttributes, $key, $value, $prefix);

        return $new;
    }

    /**
     * Sets the tag type for the suffix element.
     *
     * @param BackedEnum|false $value Tag name for the suffix element, or `false` to disable.
     *
     * @return static New instance with the updated `suffixTag` value.
     */
    public function suffixTag(BackedEnum|false $value = false): static
    {
        $new = clone $this;
        $new->suffixTag = $value;

        return $new;
    }
}
