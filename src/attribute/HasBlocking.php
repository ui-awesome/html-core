<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use InvalidArgumentException;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{Blocking, ElementAttribute};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `blocking` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/style#blocking
 */
trait HasBlocking
{
    /**
     * Sets the `blocking` attribute.
     *
     * Controls whether rendering waits for the external resource.
     *
     * @param string|UnitEnum|null $value Blocking tokens separated by spaces, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `blocking` attribute.
     *
     * {@see Blocking} for predefined enum values.
     */
    public function blocking(string|UnitEnum|null $value): static
    {
        AttributeValidator::keywords($value, Blocking::class, ElementAttribute::BLOCKING);

        return $this->addAttribute(ElementAttribute::BLOCKING, $value);
    }
}
