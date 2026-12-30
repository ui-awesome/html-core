<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider;

use PHPForge\Support\EnumDataProvider;
use uiawesome\html\core\interop\Lists;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\HtmlTest} test cases.
 */
final class ListsProvider
{
    /**
     * @phpstan-return array<string, array{UnitEnum, string}>
     */
    public static function listTags(): array
    {
        return EnumDataProvider::tagCases(Lists::class, 'list');
    }
}
