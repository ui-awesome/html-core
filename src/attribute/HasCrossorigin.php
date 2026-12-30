<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use InvalidArgumentException;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{Attribute, Crossorigin};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `crossorigin` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Attributes/crossorigin
 */
trait HasCrossorigin
{
    /**
     * Sets the `crossorigin` attribute.
     *
     * Controls credentialed requests for cross-origin resources.
     *
     * @param string|UnitEnum|null $value CORS mode token, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `crossorigin` attribute.
     *
     * {@see Crossorigin} for predefined enum values.
     */
    public function crossorigin(string|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Crossorigin::class, Attribute::CROSSORIGIN);

        return $this->addAttribute(Attribute::CROSSORIGIN, $value);
    }
}
