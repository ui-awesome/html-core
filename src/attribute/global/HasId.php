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
 * Provides an immutable API for the `id` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/id
 */
trait HasId
{
    /**
     * Sets the `id` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Element identifier without whitespace, or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `id` attribute.
     */
    public function id(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::ID, GlobalAttribute::ID);

        return $this->addAttribute(GlobalAttribute::ID, $value);
    }
}
