<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `name` attribute of elements that are not form controls.
 *
 * {@see HasControlName} for form controls.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Attributes/name
 */
trait HasName
{
    /**
     * Sets the `name` attribute.
     *
     * Names a form, a group of `<details>` elements or a piece of metadata.
     *
     * @param string|Stringable|UnitEnum|null $value Name value, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is empty.
     *
     * @return static New instance with the updated `name` attribute.
     */
    public function name(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_EMPTY, ElementAttribute::NAME);

        return $this->addAttribute(ElementAttribute::NAME, $value);
    }
}
