<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support\Stub;

use Stringable;
use UIAwesome\Html\Core\Element\BaseInput;
use UIAwesome\Html\Interop\Voids;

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
    protected function getTag(): Voids
    {
        return Voids::INPUT;
    }

    /**
     * Returns the class-level defaults applied by `tag()`: the input template and the `text` type.
     *
     * @return array Default template and type.
     *
     * @phpstan-return array<string, mixed>
     */
    protected function loadDefault(): array
    {
        return parent::loadDefault() + ['type' => ['text']];
    }

    /**
     * Renders the `<input>` element with its prefix and suffix.
     *
     * @return string Rendered HTML for the `<input>` element.
     */
    protected function run(): string
    {
        return $this->buildElement();
    }
}
