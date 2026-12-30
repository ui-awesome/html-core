<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `lang` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/lang
 */
trait HasLang
{
    /**
     * Sets the `lang` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value BCP 47 language tag, an empty string for an unknown language, or
     * `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `lang` attribute.
     */
    public function lang(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::LANGUAGE_TAG, GlobalAttribute::LANG, allowEmpty: true);

        return $this->addAttribute(GlobalAttribute::LANG, $value);
    }
}
