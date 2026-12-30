<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `hreflang` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/link#hreflang
 */
trait HasHreflang
{
    /**
     * Sets the `hreflang` attribute.
     *
     * Declares the language of the linked resource.
     *
     * @param string|Stringable|UnitEnum|null $value BCP 47 language tag, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `hreflang` attribute.
     */
    public function hreflang(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::LANGUAGE_TAG, ElementAttribute::HREFLANG);

        return $this->addAttribute(ElementAttribute::HREFLANG, $value);
    }
}
