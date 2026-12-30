<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{AsValue, ElementAttribute};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `as` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/link#as
 */
trait HasAs
{
    /**
     * Sets the `as` attribute.
     *
     * Identifies the resource type for preload and modulepreload links.
     *
     * @param string|Stringable|UnitEnum|null $value Resource type token, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `as` attribute.
     *
     * {@see AsValue} for predefined enum values.
     */
    public function as(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, AsValue::class, ElementAttribute::AS);

        return $this->addAttribute(ElementAttribute::AS, $value);
    }
}
