<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use InvalidArgumentException;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\core\mixin\HasAttributes;

/**
 * Provides an immutable API for the `tabindex` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/tabindex
 */
trait HasTabindex
{
    /**
     * Sets the `tabindex` attribute.
     *
     * A negative value makes the element focusable but not reachable with sequential keyboard navigation.
     *
     * @param int|string|null $value Tab order as an integer or integer string, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If a string value is not an integer.
     *
     * @return static New instance with the updated `tabindex` attribute.
     */
    public function tabIndex(int|string|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::INTEGER, GlobalAttribute::TABINDEX);

        return $this->addAttribute(GlobalAttribute::TABINDEX, $value);
    }
}
