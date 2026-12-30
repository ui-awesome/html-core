<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

use BackedEnum;
use Override;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;

/**
 * Stub for inline tag that exposes `buildElement()` with `tokenValues` parameter.
 *
 * Used to test the spread operator behavior in {@see BaseInline::buildElement()} when merging token template values
 * with additional token values.
 */
final class TagInlineWithTokenValues extends BaseInline
{
    /**
     * Additional token values to pass to {@see BaseInline::buildElement()}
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
     * Returns the tag enumeration for the `<span>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<span>`.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return Inline::SPAN;
    }

    /**
     * Renders the `<span>` element with its content, attributes and token values.
     *
     * @return string Rendered HTML for the `<span>` element.
     */
    #[Override]
    protected function run(): string
    {
        return $this->buildElement($this->getContent(), $this->tokenValues);
    }
}
