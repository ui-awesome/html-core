<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use InvalidArgumentException;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{Attribute, Fetchpriority};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `fetchpriority` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Attributes/fetchpriority
 */
trait HasFetchpriority
{
    /**
     * Sets the `fetchpriority` attribute.
     *
     * Hints the browser about the fetch priority for the resource.
     *
     * @param string|UnitEnum|null $value Fetch priority token, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `fetchpriority` attribute.
     *
     * {@see Fetchpriority} for predefined enum values.
     */
    public function fetchpriority(string|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Fetchpriority::class, Attribute::FETCHPRIORITY);

        return $this->addAttribute(Attribute::FETCHPRIORITY, $value);
    }
}
