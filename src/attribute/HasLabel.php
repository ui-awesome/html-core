<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use Stringable;
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `label` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/option#label
 */
trait HasLabel
{
    /**
     * Sets the `label` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Label text, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `label` attribute.
     */
    public function label(string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(ElementAttribute::LABEL, $value);
    }
}
