<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use InvalidArgumentException;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{Draggable, GlobalAttribute};
use uiawesome\html\core\mixin\HasAttributes;

use function is_bool;

/**
 * Provides an immutable API for the `spellcheck` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/spellcheck
 */
trait HasSpellcheck
{
    /**
     * Sets the `spellcheck` attribute.
     *
     * @param bool|string|null $value Spellcheck state. Use `true` or `false`, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `spellcheck` attribute.
     */
    public function spellcheck(bool|string|null $value): static
    {
        if (is_bool($value)) {
            $value = $value ? 'true' : 'false';
        }

        // `spellcheck` has the same keywords as `draggable`
        AttributeValidator::keyword($value, Draggable::class, GlobalAttribute::SPELLCHECK);

        return $this->addAttribute(GlobalAttribute::SPELLCHECK, $value);
    }
}
