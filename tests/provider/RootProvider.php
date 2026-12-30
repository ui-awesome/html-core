<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider;

use PHPForge\Support\EnumDataProvider;
use uiawesome\html\core\interop\Root;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\HtmlTest} test cases.
 */
final class RootProvider
{
    /**
     * @phpstan-return array<string, array{UnitEnum, string}>
     */
    public static function rootTags(): array
    {
        return EnumDataProvider::tagCases(Root::class, 'root');
    }
}
