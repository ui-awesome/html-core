<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Block element for the benchmark corpus that renders the `<div>` tag with a class from its class-level defaults.
 */
final class Container extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<div>` element.
     *
     * @return Block Tag enumeration instance for `<div>`.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::DIV;
    }

    /**
     * Returns this tag with its class-level defaults: the `container` class.
     *
     * @return static Tag with its defaults.
     */
    #[Override]
    protected function loadDefault(): static
    {
        return parent::loadDefault()->class('container');
    }
}
