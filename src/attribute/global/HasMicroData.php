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
 * Provides an immutable API for microdata attributes.
 *
 * @mixin HasAttributes
 */
trait HasMicroData
{
    /**
     * Sets the `itemid` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Microdata item ID, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `itemid` attribute.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/itemid
     */
    public function itemId(string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(GlobalAttribute::ITEMID, $value);
    }

    /**
     * Sets the `itemprop` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Unique property names or absolute URLs separated by spaces, or
     * `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `itemprop` attribute.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/itemprop
     */
    public function itemProp(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::uniqueTokens($value, Syntax::ITEM_PROPERTIES, GlobalAttribute::ITEMPROP);

        return $this->addAttribute(GlobalAttribute::ITEMPROP, $value);
    }

    /**
     * Sets the `itemref` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Space-separated list of unique IDs, or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `itemref` attribute.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/itemref
     */
    public function itemRef(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::uniqueTokens($value, Syntax::UNIQUE_IDS, GlobalAttribute::ITEMREF);

        return $this->addAttribute(GlobalAttribute::ITEMREF, $value);
    }

    /**
     * Sets the `itemscope` attribute.
     *
     * @param bool|null $value Whether to enable itemscope, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `itemscope` attribute.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/itemscope
     */
    public function itemScope(bool|null $value): static
    {
        return $this->addAttribute(GlobalAttribute::ITEMSCOPE, $value);
    }

    /**
     * Sets the `itemtype` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Unique absolute URLs separated by spaces, or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `itemtype` attribute.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/itemtype
     */
    public function itemType(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::uniqueTokens($value, Syntax::ITEM_TYPES, GlobalAttribute::ITEMTYPE);

        return $this->addAttribute(GlobalAttribute::ITEMTYPE, $value);
    }
}
