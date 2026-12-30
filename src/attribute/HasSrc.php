<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `src` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Attributes/src
 */
trait HasSrc
{
    /**
     * Sets the `src` attribute.
     *
     * Specifies the resource URL.
     *
     * @param string|Stringable|UnitEnum|null $value Resource URL, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is blank.
     *
     * @return static New instance with the updated `src` attribute.
     */
    public function src(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_BLANK, Attribute::SRC);

        return $this->addAttribute(Attribute::SRC, $value);
    }
}
