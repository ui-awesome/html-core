<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{Charset, ElementAttribute};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `charset` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/meta#charset
 */
trait HasCharset
{
    /**
     * Sets the `charset` attribute.
     *
     * Declares the document character encoding.
     *
     * @param string|Stringable|UnitEnum|null $value Encoding label 'utf-8', the only valid one, or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `charset` attribute.
     *
     * {@see Charset} for predefined enum values.
     */
    public function charset(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Charset::class, ElementAttribute::CHARSET);

        return $this->addAttribute(ElementAttribute::CHARSET, $value);
    }
}
