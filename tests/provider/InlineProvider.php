<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider;

use PHPForge\Support\EnumDataProvider;
use uiawesome\html\core\interop\Inline;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\HtmlTest} test cases.
 */
final class InlineProvider
{
    /**
     * @phpstan-return array<string, array{UnitEnum, string}>
     */
    public static function inlineTags(): array
    {
        return EnumDataProvider::tagCases(Inline::class, 'inline');
    }
}
