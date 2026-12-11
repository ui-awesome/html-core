<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support\Stub;

use Stringable;
use UIAwesome\Html\Core\Element\BaseInput;
use UIAwesome\Html\Interop\Voids;

/**
 * Input element for the benchmark corpus that renders the `<input>` tag with its prefix and suffix template.
 */
final class Input extends BaseInput
{
    /**
     * Sets the `value` attribute.
     *
     * @param int|string|Stringable|null $value Value of the control, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `value` attribute.
     */
    public function value(int|string|Stringable|null $value): static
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
     * Renders the `<input>` element with its prefix and suffix.
     *
     * @return string Rendered HTML for the `<input>` element.
     */
    protected function run(): string
    {
        return $this->buildElement();
    }
}
