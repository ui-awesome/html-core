<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\support\stub;

use BackedEnum;
use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Stub for a block tag with a class set by {@see TagBlockWithDefaults::loadDefault()}.
 *
 * Intentionally not `final`: tests extend it to add and replace defaults.
 */
class TagBlockWithDefaults extends BaseBlock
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

    /**
     * Returns this tag with its default class.
     *
     * @return static Tag with its defaults.
     */
    #[Override]
    protected function loadDefault(): static
    {
        return parent::loadDefault()->class('default-class');
    }
}
