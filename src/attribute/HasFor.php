<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `for` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Attributes/for
 */
trait HasFor
{
    /**
     * Sets the `for` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Space-separated list of unique related IDs, or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `for` attribute.
     */
    public function for(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::uniqueTokens($value, Syntax::UNIQUE_IDS, Attribute::FOR);

        return $this->addAttribute(Attribute::FOR, $value);
    }
}
