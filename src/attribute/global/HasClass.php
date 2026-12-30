<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use Stringable;
use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\helper\CSSClass;
use UnitEnum;

/**
 * Provides an immutable API for the `class` attribute.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/class
 */
trait HasClass
{
    /**
     * Sets the `class` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value CSS class value, or `null` to remove the attribute, also the classes
     * of a theme.
     * @param bool $override Whether to override existing classes, also those of a theme (`true`), or merge (`false`).
     *
     * @return static New instance with the updated `class` attribute.
     */
    public function class(string|Stringable|UnitEnum|null $value, bool $override = false): static
    {
        $new = clone $this;

        if ($value === null || $override) {
            $name = GlobalAttribute::CLASS_CSS->value;

            unset($new->attributes[$name]);

            $new->removed[$name] = null;
        }

        CSSClass::add($new->attributes, $value);

        return $new;
    }
}
