<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use InvalidArgumentException;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{GlobalAttribute, Popover};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `popover` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/popover
 */
trait HasPopover
{
    /**
     * Sets the `popover` attribute.
     *
     * @param string|UnitEnum|null $value Popover state ('auto', 'hint', 'manual'), or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the provided value is not valid.
     *
     * @return static New instance with the updated `popover` attribute.
     *
     * {@see Popover} for predefined enum values.
     */
    public function popover(string|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Popover::class, GlobalAttribute::POPOVER);

        return $this->addAttribute(GlobalAttribute::POPOVER, $value);
    }
}
