<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support\Stub;

use UIAwesome\Html\Core\Element\BaseInput;
use UIAwesome\Html\Core\Html;
use UIAwesome\Html\Interop\{Inline, Voids};

/**
 * Input element for the benchmark corpus that renders a form field: label, `<input>` tag, hint and error.
 *
 * The label, hint and error reach the template as extra token values, as form field packages pass them.
 */
final class FieldInput extends BaseInput
{
    /**
     * Error message, rendered as the `{error}` token.
     */
    private string $error = '';

    /**
     * Hint text, rendered as the `{hint}` token.
     */
    private string $hint = '';

    /**
     * Label text, rendered as the `{label}` token.
     */
    private string $label = '';

    /**
     * Sets the error message.
     *
     * @param string $value Error message, or an empty string for none.
     *
     * @return static New instance with the updated error message.
     */
    public function error(string $value): static
    {
        $new = clone $this;
        $new->error = $value;

        return $new;
    }

    /**
     * Sets the hint text.
     *
     * @param string $value Hint text, or an empty string for none.
     *
     * @return static New instance with the updated hint text.
     */
    public function hint(string $value): static
    {
        $new = clone $this;
        $new->hint = $value;

        return $new;
    }

    /**
     * Sets the label text.
     *
     * @param string $value Label text, or an empty string for none.
     *
     * @return static New instance with the updated label text.
     */
    public function label(string $value): static
    {
        $new = clone $this;
        $new->label = $value;

        return $new;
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
     * Returns the class-level defaults applied by `tag()`: a template with the label, hint and error tokens.
     *
     * @return array Default template.
     *
     * @phpstan-return array<string, mixed>
     */
    protected function loadDefault(): array
    {
        return ['template' => ["{label}\n{prefix}{tag}{suffix}\n{hint}\n{error}"]] + parent::loadDefault();
    }

    /**
     * Renders the field with the label, hint and error as extra token values.
     *
     * @return string Rendered HTML for the field.
     */
    protected function run(): string
    {
        return $this->buildElement(
            '',
            [
                '{label}' => $this->label === ''
                    ? ''
                    : Html::inline(Inline::LABEL, $this->label, ['for' => $this->getAttribute('id')], true),
                '{hint}' => $this->hint === ''
                    ? ''
                    : Html::inline(Inline::SMALL, $this->hint, ['class' => 'form-text'], true),
                '{error}' => $this->error === ''
                    ? ''
                    : Html::inline(Inline::SPAN, $this->error, ['class' => 'invalid-feedback'], true),
            ],
        );
    }
}
