<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider;

use PHPForge\Support\EnumDataProvider;
use uiawesome\html\core\interop\Block;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\HtmlTest} test cases.
 */
final class BlockProvider
{
    /**
     * @phpstan-return array<string, array{UnitEnum, string}>
     */
    public static function blockTags(): array
    {
        return EnumDataProvider::tagCases(Block::class, 'block');
    }
}
