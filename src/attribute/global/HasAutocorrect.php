<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use InvalidArgumentException;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\Autocorrect;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the HTML `autocorrect` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Global_attributes/autocorrect
 */
trait HasAutocorrect
{
    /**
     * Sets the `autocorrect` attribute.
     *
     * @param string|UnitEnum|null $value Autocorrect behavior ('on' or 'off'), or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException if the provided value is not valid.
     *
     * @return static New instance with the updated `autocorrect` attribute.
     *
     * {@see Autocorrect} for predefined enum values.
     */
    public function autocorrect(string|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Autocorrect::class, 'autocorrect');

        return $this->addAttribute('autocorrect', $value);
    }
}
