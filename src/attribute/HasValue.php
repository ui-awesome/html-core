<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use Stringable;
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `value` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Attributes/value
 */
trait HasValue
{
    /**
     * Sets the `value` attribute.
     *
     * Defines the current value for the element.
     *
     * @param bool|float|int|string|Stringable|UnitEnum|null $value Element value as bool, int, float, string,
     * Stringable, UnitEnum, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `value` attribute.
     */
    public function value(bool|float|int|string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(ElementAttribute::VALUE, $value);
    }
}
