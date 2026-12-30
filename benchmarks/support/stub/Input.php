<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

use Override;
use Stringable;
use uiawesome\html\core\element\BaseInput;
use uiawesome\html\core\interop\Voids;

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
    #[Override]
    protected function getTag(): Voids
    {
        return Voids::INPUT;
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
