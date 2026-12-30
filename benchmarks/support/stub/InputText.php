<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

use Override;
use Stringable;
use uiawesome\html\core\element\BaseInput;
use uiawesome\html\core\interop\Voids;

/**
 * Input element for the benchmark corpus that renders a text `<input>` tag, typed by its class-level defaults.
 */
final class InputText extends BaseInput
{
    /**
     * Sets the `placeholder` attribute.
     *
     * @param string|Stringable|null $value Placeholder text, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `placeholder` attribute.
     */
    public function placeholder(string|Stringable|null $value): static
    {
        return $this->addAttribute('placeholder', $value);
    }

    /**
     * Sets the `required` attribute.
     *
     * @param bool $value Whether the control is required.
     *
     * @return static New instance with the updated `required` attribute.
     */
    public function required(bool $value): static
    {
        return $this->addAttribute('required', $value);
    }

    /**
     * Sets the `value` attribute.
     *
     * @param string|Stringable|null $value Value of the control, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `value` attribute.
     */
    public function value(string|Stringable|null $value): static
    {
        return $this->addAttribute('value', $value);
    }

    /**
     * Returns the tag enumeration for the `<input>` element.
     *
     * @return Voids Tag enumeration instance for `<input>`.
     */
    #[Override]
    protected function getTag(): Voids
    {
        return Voids::INPUT;
    }

    /**
     * Returns this tag with its class-level defaults: the `text` type.
     *
     * @return static Tag with its defaults.
     */
    #[Override]
    protected function loadDefault(): static
    {
        return parent::loadDefault()->type('text');
    }

    /**
     * Renders the `<input>` element with its prefix and suffix.
     *
     * @return string Rendered HTML for the `<input>` element.
     */
    #[Override]
    protected function run(): string
    {
        return $this->buildElement();
    }
}
