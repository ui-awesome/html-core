<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `accesskey` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/accesskey
 */
trait HasAccesskey
{
    /**
     * Sets the `accesskey` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Access key character, or several unique characters separated by
     * spaces, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `accesskey` attribute.
     */
    public function accesskey(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::uniqueTokens($value, Syntax::ACCESS_KEYS, GlobalAttribute::ACCESSKEY);

        return $this->addAttribute(GlobalAttribute::ACCESSKEY, $value);
    }
}
