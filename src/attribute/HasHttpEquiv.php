<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{ElementAttribute, HttpEquiv};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `http-equiv` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/meta/http-equiv
 */
trait HasHttpEquiv
{
    /**
     * Sets the `http-equiv` attribute.
     *
     * Declares the pragma directive for the metadata entry.
     *
     * @param string|Stringable|UnitEnum|null $value Pragma directive token, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `http-equiv` attribute.
     *
     * {@see HttpEquiv} for predefined enum values.
     */
    public function httpEquiv(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, HttpEquiv::class, ElementAttribute::HTTP_EQUIV);

        return $this->addAttribute(ElementAttribute::HTTP_EQUIV, $value);
    }
}
