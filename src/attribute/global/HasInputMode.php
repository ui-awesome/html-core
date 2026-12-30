<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use InvalidArgumentException;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{GlobalAttribute, InputMode};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `inputmode` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/inputmode
 */
trait HasInputMode
{
    /**
     * Sets the `inputmode` attribute.
     *
     * @param string|UnitEnum|null $value Input mode value ('decimal', 'email', 'none', 'numeric', 'search', 'tel',
     * 'text', 'url', or `null` to remove the attribute).
     *
     * @throws InvalidArgumentException If the provided value is not valid.
     *
     * @return static New instance with the updated `inputmode` attribute.
     */
    public function inputMode(string|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, InputMode::class, GlobalAttribute::INPUTMODE);

        return $this->addAttribute(GlobalAttribute::INPUTMODE, $value);
    }
}
