<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\{Attribute, Rel};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `rel` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Attributes/rel
 */
trait HasRel
{
    /**
     * Sets the `rel` attribute.
     *
     * Defines the relationship between the current document and the linked resource.
     *
     * @param string|Stringable|UnitEnum|null $value Link type, or several unique link types separated by spaces, or
     * `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `rel` attribute.
     *
     * {@see Rel} for common link types.
     */
    public function rel(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::uniqueTokens($value, Syntax::LINK_TYPES, Attribute::REL);

        return $this->addAttribute(Attribute::REL, $value);
    }
}
