<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use InvalidArgumentException;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\{Attribute, Target};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `target` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Attributes/target
 */
trait HasTarget
{
    /**
     * Sets the `target` attribute.
     *
     * Defines the navigable that receives the link or form submission.
     *
     * @param string|UnitEnum|null $value Navigable name that does not start with an underscore, a predefined
     * keyword, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `target` attribute.
     *
     * {@see Target} for the predefined keywords.
     */
    public function target(string|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NAVIGABLE_TARGET, Attribute::TARGET);

        return $this->addAttribute(Attribute::TARGET, $value);
    }
}
