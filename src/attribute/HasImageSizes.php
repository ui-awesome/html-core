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
 * Provides an immutable API for the `imagesizes` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/link#imagesizes
 */
trait HasImageSizes
{
    /**
     * Sets the `imagesizes` attribute.
     *
     * Defines the image sizes descriptor list for preload links.
     *
     * @param string|Stringable|UnitEnum|null $value Image sizes descriptor list, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is blank.
     *
     * @return static New instance with the updated `imagesizes` attribute.
     */
    public function imagesizes(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_BLANK, ElementAttribute::IMAGESIZES);

        return $this->addAttribute(ElementAttribute::IMAGESIZES, $value);
    }
}
