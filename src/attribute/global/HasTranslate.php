<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use InvalidArgumentException;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{GlobalAttribute, Translate};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `translate` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/translate
 */
trait HasTranslate
{
    /**
     * Sets the `translate` attribute.
     *
     * @param bool|string|UnitEnum|null $value Translation behavior. Use 'yes', 'no', `true`, `false`, or `null` to
     * remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `translate` attribute.
     *
     * {@see Translate} for predefined enum values.
     */
    public function translate(bool|string|UnitEnum|null $value): static
    {
        $value = match ($value) {
            true, 'true' => 'yes',
            false, 'false' => 'no',
            default => $value,
        };

        AttributeValidator::keyword($value, Translate::class, GlobalAttribute::TRANSLATE);

        return $this->addAttribute(GlobalAttribute::TRANSLATE, $value);
    }
}
