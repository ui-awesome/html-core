<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

use BackedEnum;
use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Stub for a block tag implementation.
 *
 * Supplies a minimal {@see BaseBlock} implementation that always resolves to the `<div>` tag, supporting deterministic
 * assertions in unit tests involving block element rendering.
 */
final class TagBlock extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<div>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<div>`.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return Block::DIV;
    }
}
