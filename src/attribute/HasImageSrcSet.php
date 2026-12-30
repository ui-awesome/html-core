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
 * Provides an immutable API for the `imagesrcset` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/link#imagesrcset
 */
trait HasImageSrcSet
{
    /**
     * Sets the `imagesrcset` attribute.
     *
     * Defines the image srcset descriptor list for preload links.
     *
     * @param string|Stringable|UnitEnum|null $value Image srcset descriptor list, or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException If the value is blank.
     *
     * @return static New instance with the updated `imagesrcset` attribute.
     */
    public function imagesrcset(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_BLANK, ElementAttribute::IMAGESRCSET);

        return $this->addAttribute(ElementAttribute::IMAGESRCSET, $value);
    }
}
