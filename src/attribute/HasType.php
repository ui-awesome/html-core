<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{Attribute, Type};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `type` attribute of form controls.
 *
 * Restricted to the `<input>` control types. Elements that read `type` as an open MIME hint declare their own setter
 * instead of using this trait.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input#input_types
 */
trait HasType
{
    /**
     * Sets the `type` attribute.
     *
     * Restricts the value to the `<input>` control types.
     *
     * @param string|Stringable|UnitEnum|null $value Input control type, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not an `<input>` control type.
     *
     * @return static New instance with the updated `type` attribute.
     *
     * {@see Type} for predefined enum values.
     */
    public function type(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Type::class, Attribute::TYPE);

        return $this->addAttribute(Attribute::TYPE, $value);
    }
}
