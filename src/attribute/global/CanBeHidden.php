<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use InvalidArgumentException;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{GlobalAttribute, Hidden};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

use function is_bool;

/**
 * Provides an immutable API for the `hidden` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/hidden
 */
trait CanBeHidden
{
    /**
     * Sets the `hidden` attribute.
     *
     * @param bool|string|UnitEnum|null $value Hidden state. Use `true` to hide, 'until-found' to hide until
     * find-in-page or fragment navigation reveals the content, `false` to show, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `hidden` attribute.
     *
     * {@see Hidden} for predefined enum values.
     */
    public function hidden(bool|string|UnitEnum|null $value): static
    {
        if (is_bool($value) === false) {
            AttributeValidator::keyword($value, Hidden::class, GlobalAttribute::HIDDEN);
        }

        return $this->addAttribute(GlobalAttribute::HIDDEN, $value);
    }
}
