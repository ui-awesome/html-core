<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{Attribute, Referrerpolicy};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `referrerpolicy` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Attributes/referrerpolicy
 */
trait HasReferrerpolicy
{
    /**
     * Sets the `referrerpolicy` attribute.
     *
     * Controls how much referrer information is sent with requests.
     *
     * @param string|Stringable|UnitEnum|null $value Referrer policy token, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `referrerpolicy` attribute.
     *
     * {@see Referrerpolicy} for predefined enum values.
     */
    public function referrerpolicy(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Referrerpolicy::class, Attribute::REFERRERPOLICY);

        return $this->addAttribute(Attribute::REFERRERPOLICY, $value);
    }
}
