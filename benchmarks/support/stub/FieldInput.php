<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

use Override;
use uiawesome\html\core\element\BaseInput;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Inline, Voids};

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
    #[Override]
    protected function getTag(): Voids
    {
        return Voids::INPUT;
    }

    /**
     * Returns this tag with its class-level defaults: a template with the label, hint and error tokens.
     *
     * @return static Tag with its defaults.
     */
    #[Override]
    protected function loadDefault(): static
    {
        return parent::loadDefault()->template("{label}\n{prefix}{tag}{suffix}\n{hint}\n{error}");
    }

    /**
     * Renders the field with the label, hint and error as extra token values.
     *
     * @return string Rendered HTML for the field.
     */
    #[Override]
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
