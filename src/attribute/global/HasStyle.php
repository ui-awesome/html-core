<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use Stringable;
use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `style` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/style
 */
trait HasStyle
{
    /**
     * Sets the `style` attribute.
     *
     * @param mixed[]|string|Stringable|UnitEnum|null $value Style value as a CSS string, an associative array of CSS
     * property-value pairs, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `style` attribute.
     */
    public function style(array|string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(GlobalAttribute::STYLE, $value);
    }
}
