<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{Decoding, ElementAttribute};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `decoding` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/img#decoding
 */
trait HasDecoding
{
    /**
     * Sets the `decoding` attribute.
     *
     * Hints whether the browser decodes the image together with other content or separately.
     *
     * @param string|Stringable|UnitEnum|null $value Decoding hint token, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `decoding` attribute.
     *
     * {@see Decoding} for predefined enum values.
     */
    public function decoding(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Decoding::class, ElementAttribute::DECODING);

        return $this->addAttribute(ElementAttribute::DECODING, $value);
    }
}
