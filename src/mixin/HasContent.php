<?php

declare(strict_types=1);

namespace uiawesome\html\core\mixin;

use Stringable;
use uiawesome\html\core\contracts\RenderableInterface;
use uiawesome\html\core\{Html, Markup};
use UnitEnum;

/**
 * Provides an immutable API for managing element content.
 */
trait HasContent
{
    /**
     * Markup of the content.
     */
    protected string $content = '';

    /**
     * Clears the content without changing other component state.
     *
     * @return static New instance with empty content.
     */
    public function clearContent(): static
    {
        $clone = clone $this;
        $clone->content = '';

        return $clone;
    }

    /**
     * Appends content.
     *
     * A string is text, which is encoded. An element, a component or a {@see Markup} renders its own markup.
     *
     * @param string|Stringable|UnitEnum ...$values Text, or elements. A backed enum gives its value and a pure one its
     * name.
     *
     * @return static New instance with the appended content.
     */
    public function content(string|Stringable|UnitEnum ...$values): static
    {
        $clone = clone $this;

        foreach ($values as $value) {
            $clone->content .= Html::content($value);
        }

        return $clone;
    }

    /**
     * Returns the content assigned to the element.
     *
     * @return string Markup of the content. Never `null`.
     */
    public function getContent(): string
    {
        return $this->content;
    }

    /**
     * Appends an element on its own line.
     *
     * @param RenderableInterface $element Element to append.
     *
     * @return static New instance with the appended element.
     */
    protected function appendElement(RenderableInterface $element): static
    {
        return $this->content($this->content === '' ? '' : "\n", $element);
    }
}
