<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use InvalidArgumentException;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{Draggable, GlobalAttribute};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

use function is_bool;

/**
 * Provides an immutable API for the `draggable` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/draggable
 */
trait HasDraggable
{
    /**
     * Sets the `draggable` attribute.
     *
     * @param bool|string|UnitEnum|null $value Draggable state. Use `true` or `false`, or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException if the provided value is not valid.
     *
     * @return static New instance with the updated `draggable` attribute.
     *
     * {@see Draggable} for predefined enum values.
     */
    public function draggable(bool|string|UnitEnum|null $value): static
    {
        if (is_bool($value)) {
            $value = $value ? 'true' : 'false';
        }

        AttributeValidator::keyword($value, Draggable::class, GlobalAttribute::DRAGGABLE);

        return $this->addAttribute(GlobalAttribute::DRAGGABLE, $value);
    }
}
