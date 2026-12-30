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
 * Provides an immutable API for the `name` attribute of form controls.
 *
 * {@see HasName} for the elements that are not submitted.
 *
 * @mixin HasAttributes
 *
 * @see https://html.spec.whatwg.org/multipage/form-control-infrastructure.html#attr-fe-name
 */
trait HasControlName
{
    /**
     * Sets the `name` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Name of the control in the submitted form, or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException If the value is empty or `isindex`, which HTML does not allow.
     *
     * @return static New instance with the updated `name` attribute.
     */
    public function name(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::CONTROL_NAME, ElementAttribute::NAME);

        return $this->addAttribute(ElementAttribute::NAME, $value);
    }
}
