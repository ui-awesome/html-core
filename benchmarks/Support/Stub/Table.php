<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support\Stub;

use UIAwesome\Html\Core\Element\BaseBlock;
use UIAwesome\Html\Interop\Table as TableTag;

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
    protected function getTag(): TableTag
    {
        return TableTag::TABLE;
    }
}
