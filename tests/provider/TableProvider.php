<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider;

use PHPForge\Support\EnumDataProvider;
use uiawesome\html\core\interop\Table;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\HtmlTest} test cases.
 */
final class TableProvider
{
    /**
     * @phpstan-return array<string, array{UnitEnum, string}>
     */
    public static function tableTags(): array
    {
        return EnumDataProvider::tagCases(Table::class, 'table');
    }
}
