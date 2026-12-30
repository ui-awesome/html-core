<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider\attribute;

use Stringable;
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\html\core\tests\attribute\HasIntegrityTest} test cases.
 */
final class IntegrityProvider
{
    /**
     * @phpstan-return array<
     *   string,
     *   array{string|Stringable|UnitEnum|null, mixed[], string|Stringable|UnitEnum|null, string, string}
     * >
     */
    public static function values(): array
    {
        $stringable = new class implements Stringable {
            public function __toString(): string
            {
                return 'sha384-oqVuAfXRKap7fdgcCY5uykM6+R9GqQ8K/uxy9rx7HNQlGYl1kPzQho1wx4JwY8wC';
            }
        };

        return [
            'empty string' => [
                '',
                [],
                '',
                '',
                'Should omit the attribute with an empty value.',
            ],
            'null' => [
                null,
                [],
                null,
                '',
                "Should return an empty string when the attribute is set to 'null'.",
            ],
            'replace existing' => [
                'sha384-newhash',
                ['integrity' => 'sha384-oldhash'],
                'sha384-newhash',
                ' integrity="sha384-newhash"',
                "Should return new 'integrity' after replacing the existing 'integrity' attribute.",
            ],
            'string' => [
                'sha384-oqVuAfXRKap7fdgcCY5uykM6+R9GqQ8K/uxy9rx7HNQlGYl1kPzQho1wx4JwY8wC',
                [],
                'sha384-oqVuAfXRKap7fdgcCY5uykM6+R9GqQ8K/uxy9rx7HNQlGYl1kPzQho1wx4JwY8wC',
                ' integrity="sha384-oqVuAfXRKap7fdgcCY5uykM6+R9GqQ8K/uxy9rx7HNQlGYl1kPzQho1wx4JwY8wC"',
                'Should return the attribute value after setting it.',
            ],
            'stringable' => [
                $stringable,
                [],
                $stringable,
                ' integrity="sha384-oqVuAfXRKap7fdgcCY5uykM6+R9GqQ8K/uxy9rx7HNQlGYl1kPzQho1wx4JwY8wC"',
                'Should return the attribute value after setting it with a Stringable instance.',
            ],
            'unset with null' => [
                null,
                ['integrity' => 'sha384-abc123'],
                null,
                '',
                "Should unset the 'integrity' attribute when 'null' is provided after a value.",
            ],
        ];
    }
}
