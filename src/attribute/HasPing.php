<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use Stringable;
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `ping` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/a#ping
 */
trait HasPing
{
    /**
     * Sets the `ping` attribute.
     *
     * Defines the space-separated URL list for ping tracking.
     *
     * @param string|Stringable|UnitEnum|null $value Ping URL list, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `ping` attribute.
     */
    public function ping(string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(ElementAttribute::PING, $value);
    }
}
