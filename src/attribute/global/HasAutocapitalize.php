<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use InvalidArgumentException;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\Autocapitalize;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the HTML `autocapitalize` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Global_attributes/autocapitalize
 */
trait HasAutocapitalize
{
    /**
     * Sets the `autocapitalize` attribute.
     *
     * @param string|UnitEnum|null $value Capitalization behavior ('none', 'off', 'sentences', 'on', 'words',
     * 'characters'), or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException if the provided value is not valid.
     *
     * @return static New instance with the updated `autocapitalize` attribute.
     *
     * {@see Autocapitalize} for predefined enum values.
     */
    public function autocapitalize(string|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Autocapitalize::class, 'autocapitalize');

        return $this->addAttribute('autocapitalize', $value);
    }
}
