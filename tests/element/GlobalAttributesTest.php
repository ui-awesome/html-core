<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\element;

use Closure;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\tests\provider\GlobalAttributesProvider;
use uiawesome\html\core\tests\support\stub\{TagBlock, TagInline, TagInput, TagVoid};
use uiawesome\html\helper\Attributes;

/**
 * Unit tests for the global attributes, which every element base has.
 *
 * {@see GlobalAttributesProvider} for test case data providers.
 *
 * @phpstan-import-type Tag from GlobalAttributesProvider
 */
#[Group('element')]
final class GlobalAttributesTest extends TestCase
{
    /**
     * @phpstan-param Closure(Tag): Tag $configure
     */
    #[DataProviderExternal(GlobalAttributesProvider::class, 'setters')]
    public function testEveryBaseHasSetter(Closure $configure, string $expected): void
    {
        foreach ([TagBlock::tag(), TagInline::tag(), TagInput::tag(), TagVoid::tag()] as $tag) {
            self::assertSame(
                $expected,
                Attributes::render($configure($tag)->getAttributes()),
                "Attribute must be set on '" . $tag::class . "'.",
            );
        }
    }
}
