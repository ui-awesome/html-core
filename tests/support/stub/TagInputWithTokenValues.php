<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

use BackedEnum;
use Override;
use uiawesome\html\core\element\BaseInput;
use uiawesome\html\core\interop\Voids;

/**
 * Stub for input tag that exposes `buildElement()` with `tokenValues` parameter.
 *
 * Used to test the spread operator behavior in {@see BaseInput::buildElement()} when merging token template values
 * with additional token values.
 */
final class TagInputWithTokenValues extends BaseInput
{
    /**
     * Additional token values to pass to {@see BaseInput::buildElement()}.
     *
     * @phpstan-var array<string, string>
     */
    private array $tokenValues = [];

    /**
     * Sets additional token values for template rendering.
     *
     * @param array $tokenValues Additional token values.
     *
     * @return static New instance with the updated `tokenValues` value.
     *
     * @phpstan-param array<string, string> $tokenValues
     */
    public function tokenValues(array $tokenValues): static
    {
        $new = clone $this;
        $new->tokenValues = $tokenValues;

        return $new;
    }

    /**
     * Returns the tag enumeration for the `<input>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<input>`.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return Voids::INPUT;
    }

    /**
     * Renders the `<input>` element with its attributes and token values.
     *
     * @return string Rendered HTML for the `<input>` element.
     */
    #[Override]
    protected function run(): string
    {
        return $this->buildElement('', $this->tokenValues);
    }
}
