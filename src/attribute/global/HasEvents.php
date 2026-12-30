<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\global;

use Closure;
use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\helper\AttributeBag;
use UnitEnum;

/**
 * Provides an immutable API for `on*` event attributes.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes#event_handler_attributes
 */
trait HasEvents
{
    /**
     * Sets an `on*` event attribute.
     *
     * @param string|UnitEnum $key Event attribute key with or without the leading `on` prefix.
     * @param Closure(): mixed|string|Stringable|UnitEnum|null $value JavaScript handler code, or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException if one or more arguments are invalid, of incorrect type or format.
     *
     * @return static New instance with the updated `on*` event attribute.
     */
    public function addEvent(string|UnitEnum $key, string|Closure|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(AttributeBag::normalizeKey($key, 'on'), $value);
    }

    /**
     * Sets multiple `on*` event attributes.
     *
     * @param mixed[] $values Associative array of event keys and handlers. Values may be Stringable, Closure, string,
     * or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException if one or more arguments are invalid, of incorrect type or format.
     *
     * @return static New instance with the updated `on*` event attributes.
     */
    public function events(array $values): static
    {
        return $this->attributes($values, 'on');
    }

    /**
     * Removes an `on*` event attribute.
     *
     * @param string|UnitEnum $key Event name or enum case to remove.
     *
     * @throws InvalidArgumentException if the event key is invalid.
     *
     * @return static New instance with the specified `on*` event attribute removed.
     */
    public function removeEvent(string|UnitEnum $key): static
    {
        return $this->addAttribute(AttributeBag::normalizeKey($key, 'on'), null);
    }
}
