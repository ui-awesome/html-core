<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use Stringable;
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `sizes` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/link#sizes
 */
trait HasSizes
{
    /**
     * Sets the `sizes` attribute.
     *
     * Defines the icon size descriptors for the linked resource.
     *
     * @param string|Stringable|UnitEnum|null $value Icon size list or 'any' token, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `sizes` attribute.
     */
    public function sizes(string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(ElementAttribute::SIZES, $value);
    }
}
