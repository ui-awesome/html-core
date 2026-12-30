<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use Closure;
use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\helper\AttributeBag;
use UnitEnum;

/**
 * Provides an immutable API for `aria-*` attributes.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/Accessibility/ARIA/Reference/Attributes
 */
trait HasAria
{
    /**
     * Sets an `aria-*` attribute.
     *
     * @param string|UnitEnum $key Aria attribute key without the `aria-` prefix.
     * @param bool|Closure(): mixed|float|int|string|Stringable|UnitEnum|null $value Aria attribute value, or `null` to
     * remove the attribute.
     *
     * @throws InvalidArgumentException if one or more arguments are invalid, of incorrect type or format.
     *
     * @return static New instance with the updated `aria-*` attribute.
     */
    public function addAriaAttribute(
        string|UnitEnum $key,
        bool|float|int|string|Closure|Stringable|UnitEnum|null $value,
    ): static {
        return $this->addAttribute(AttributeBag::normalizeKey($key, 'aria-'), $value);
    }

    /**
     * Sets multiple `aria-*` attributes.
     *
     * @param mixed[] $values Associative array of aria keys and values. Values may be scalar, Stringable, UnitEnum,
     * Closure, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException if one or more arguments are invalid, of incorrect type or format.
     *
     * @return static New instance with the updated `aria-*` attributes.
     */
    public function ariaAttributes(array $values): static
    {
        return $this->attributes($values, 'aria-');
    }

    /**
     * Removes an `aria-*` attribute.
     *
     * @param string|UnitEnum $key Aria attribute key without the `aria-` prefix.
     *
     * @return static New instance with the specified `aria-*` attribute removed.
     */
    public function removeAriaAttribute(string|UnitEnum $key): static
    {
        return $this->addAttribute(AttributeBag::normalizeKey($key, 'aria-'), null);
    }
}
