<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider;

/**
 * Lifecycle phases for {@see \uiawesome\html\core\tests\element\BlockLifecycleTest}.
 */
final class BlockLifecycleProvider
{
    /**
     * @phpstan-return array<string, array{string}>
     */
    public static function failures(): array
    {
        return [
            'after rendering' => ['after'],
            'before rendering' => ['before'],
            'opening hook' => ['begin'],
            'rendering' => ['run'],
        ];
    }

    /**
     * @phpstan-return array<string, array{string}>
     */
    public static function hooks(): array
    {
        return [
            'after rendering' => ['after'],
            'before rendering' => ['before'],
            'rendering' => ['run'],
        ];
    }
}
