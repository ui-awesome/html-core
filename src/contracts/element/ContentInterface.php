<?php

declare(strict_types=1);

namespace uiawesome\html\core\contracts\element;

use Stringable;
use uiawesome\html\core\Markup;
use UnitEnum;

/**
 * Defines the contract for elements that accept child content.
 *
 * Text is encoded, and an element, a component or a {@see Markup} renders its own markup.
 */
interface ContentInterface
{
    /**
     * Clears the content without changing other component state.
     *
     * @return static New instance with empty content.
     */
    public function clearContent(): static;

    /**
     * Appends content.
     *
     * @param string|Stringable|UnitEnum ...$values Text, or elements. A backed enum gives its value and a pure one its
     * name.
     *
     * @return static New instance with the appended content.
     */
    public function content(string|Stringable|UnitEnum ...$values): static;

    /**
     * Returns the content assigned to the element.
     *
     * @return string Markup of the content. Never `null`.
     */
    public function getContent(): string;
}
