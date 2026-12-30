<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use InvalidArgumentException;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{Direction, GlobalAttribute};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `dir` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/dir
 */
trait HasDir
{
    /**
     * Sets the `dir` attribute.
     *
     * @param string|UnitEnum|null $value Directionality value. Use 'ltr', 'rtl', or 'auto', or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `dir` attribute.
     *
     * {@see Direction} for predefined enum values.
     */
    public function dir(string|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Direction::class, GlobalAttribute::DIR);

        return $this->addAttribute(GlobalAttribute::DIR, $value);
    }
}
