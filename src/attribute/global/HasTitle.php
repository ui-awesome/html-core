<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use Stringable;
use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `title` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/title
 */
trait HasTitle
{
    /**
     * Sets the `title` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Advisory title text, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `title` attribute.
     */
    public function title(string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(GlobalAttribute::TITLE, $value);
    }
}
