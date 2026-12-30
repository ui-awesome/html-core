<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

use BackedEnum;
use Override;
use uiawesome\html\core\element\BaseInput;
use uiawesome\html\core\interop\Voids;

/**
 * Stub for an input tag implementation.
 *
 * Supplies a minimal {@see BaseInput} implementation that always resolves to the `<input>` tag, supporting
 * deterministic assertions in unit tests involving input element rendering.
 */
final class TagInput extends BaseInput
{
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
     * Renders the `<input>` element with its attributes.
     *
     * @return string Rendered HTML for the `<input>` element.
     */
    #[Override]
    protected function run(): string
    {
        return $this->buildElement();
    }
}
