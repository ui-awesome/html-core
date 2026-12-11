<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Tests\Support\Stub;

use Error;

/**
 * Stub for a class that is not a tag and whose constructor throws an {@see Error}.
 *
 * Counts its constructor calls, so tests can verify that the simple factory runs the constructor once.
 */
final class ThrowingConstructorComponent
{
    /**
     * Number of constructor calls since the last reset.
     */
    public static int $calls = 0;

    /**
     * Counts the call and throws.
     *
     * @throws Error on every call.
     */
    public function __construct()
    {
        ++self::$calls;

        throw new Error('Constructor failure.');
    }
}
