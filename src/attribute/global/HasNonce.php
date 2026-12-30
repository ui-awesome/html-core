<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use Stringable;
use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `nonce` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Global_attributes/nonce
 */
trait HasNonce
{
    /**
     * Sets the `nonce` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Cryptographic nonce value, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `nonce` attribute.
     */
    public function nonce(string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(GlobalAttribute::NONCE, $value);
    }
}
