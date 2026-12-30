<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\mixin;

use PHPUnit\Framework\Attributes\{Group, TestWith};
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use uiawesome\html\core\mixin\HasParts;
use uiawesome\html\core\tests\support\stub\{Part, TagWithParts};
use uiawesome\theme\{Recipe, Theme};

/**
 * Unit tests for the {@see HasParts} trait managing the attributes of the elements inside a tag.
 */
#[Group('mixin')]
final class HasPartsTest extends TestCase
{
    public function testAttributesOfSeveralPartsAccumulate(): void
    {
        self::assertSame(
            '<span class="theme-TABLE theme-TABLE_STRIPED a b c" title="b" lang="en"><b>Text</b></span>',
            TagWithParts::tag()
                ->theme(Theme::of(Part::class, static fn(Part $part): string => "theme-{$part->name}"))
                ->part(Part::TABLE, ['class' => 'a', 'title' => 'a'])
                ->part(Part::TABLE, ['class' => 'b', 'title' => 'b'])
                ->part(Part::TABLE_STRIPED, ['class' => 'c'])
                ->render(),
            'Theme must come first, and then the calls of the caller in the order of the parts.',
        );
    }

    public function testCallerWinsOverThemeInAnyOrder(): void
    {
        $theme = Theme::compose()
            ->with(Part::TABLE, ['class' => 'theme', 'title' => 'Theme'])
            ->with(
                Part::DROPDOWN,
                new Recipe(
                    TagWithParts::class,
                    '',
                    static fn(TagWithParts $tag): TagWithParts => $tag
                        ->part(Part::TABLE, ['class' => 'recipe', 'title' => 'Recipe'])
                        ->part(Part::TABLE, ['class' => 'last', 'role' => 'note'])
                        ->part(Part::TABLE_STRIPED, ['class' => 'striped']),
                ),
            );
        $expected = '<span class="theme recipe last a b striped" id="own" title="Own" role="note" lang="en"><b>Text</b></span>';
        $configure = static fn(TagWithParts $tag): TagWithParts => $tag
            ->part(Part::TABLE, ['class' => 'a', 'id' => 'own'])
            ->part(Part::TABLE, ['class' => 'b', 'title' => 'Own']);

        self::assertSame(
            $expected,
            $configure(TagWithParts::tag()->theme($theme, Part::DROPDOWN))->render(),
            'Attributes set after the theme must win.',
        );
        self::assertSame(
            $expected,
            $configure(TagWithParts::tag())->theme($theme, Part::DROPDOWN)->render(),
            'Attributes set before the theme must win.',
        );
    }

    #[TestWith(['attributesOf'])]
    #[TestWith(['withTheme'])]
    #[TestWith(['wrap'])]
    public function testComponentsInheritMethod(string $method): void
    {
        self::assertTrue(
            new ReflectionMethod(TagWithParts::class, $method)->isProtected(),
            'Subclasses of the component must be able to call it.',
        );
    }

    public function testElementNeedsAttributesAndContent(): void
    {
        $tag = TagWithParts::tag()->part(Part::TABLE, ['lang' => null]);

        self::assertSame(
            '<b>Text</b>',
            $tag->render(),
            'Element that exists only for its look must not be rendered without attributes.',
        );
        self::assertSame(
            "<div id=\"own\">\n<b>Text</b>\n</div>",
            $tag->attributes(['id' => 'own'])->render(),
            'Block must be rendered with attributes, around the same markup.',
        );
        self::assertSame(
            '',
            TagWithParts::tag()->attributes(['id' => 'own'])->markup('')->render(),
            'Element must not be rendered without content.',
        );
    }

    public function testOwnAttributesWinOverTheme(): void
    {
        self::assertSame(
            '<span title="Theme" lang="en"><b>Text</b></span>',
            TagWithParts::tag()
                ->theme(Theme::compose()->with(Part::TABLE, ['lang' => 'fr', 'title' => 'Theme']))
                ->render(),
            'Theme must not replace what the element needs.',
        );
    }
}
