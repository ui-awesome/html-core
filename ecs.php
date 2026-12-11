<?php

declare(strict_types=1);

use Symplify\EasyCodingStandard\Config\ECSConfig;

return ECSConfig::configure()
    ->withSets(
        [
            __DIR__ . '/vendor/php-forge/coding-standard/src/ecs-83.php',
        ],
    )
    ->withPaths(
        [
            __DIR__ . '/benchmarks',
            __DIR__ . '/src',
            __DIR__ . '/tally.php',
            __DIR__ . '/tests',
        ],
    );
