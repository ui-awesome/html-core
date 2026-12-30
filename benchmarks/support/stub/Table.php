<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support\stub;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Table as TableTag;

/**
 * Block element for the benchmark corpus that renders the `<table>` tag.
 */
final class Table extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<table>` element.
     *
     * @return TableTag Tag enumeration instance for `<table>`.
     */
    #[Override]
    protected function getTag(): TableTag
    {
        return TableTag::TABLE;
    }
}
