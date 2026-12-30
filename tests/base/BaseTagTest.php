<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\base;

use ArgumentCountError;
use Closure;
use Error;
use Override;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use uiawesome\html\core\attribute\global\HasClass;
use uiawesome\html\core\base\BaseTag;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\exception\Message;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\Inline;
use uiawesome\html\core\tests\provider\BaseTagProvider;
use uiawesome\html\core\tests\support\stub\{
    Part,
    TagBlock,
    TagBlockWithDefaults,
    TagInline,
    TagInput,
    TagWithHookedSetting,
    TagWithInheritedSetting,
    TagWithLateSetting,
};
use uiawesome\html\helper\Enum;
use uiawesome\theme\{Recipe, Theme};

/**
 * Unit tests for the {@see BaseTag} class.
 *
 * {@see BaseTagProvider} for test case data providers.
 */
#[Group('base')]
final class BaseTagTest extends TestCase
{
    public function testBeforeRunReturnFalse(): void
    {
        $tag = new class extends BaseTag {
            use HasClass;

            protected function getTag(): Inline
            {
                return Inline::SPAN;
            }

            protected function beforeRun(): bool
            {
                return false;
            }

            protected function run(): string
            {
                return Html::inline($this->getTag(), '', $this->attributes, encode: false);
            }
        };

        self::assertEmpty(
            $tag->render(),
            "Expected empty output when 'beforeRun()' method returns 'false'.",
        );
    }

    public function testDefinesAfterRunAsProtectedLifecycleHook(): void
    {
        self::assertTrue(
            new ReflectionMethod(BaseTag::class, 'afterRun')->isProtected(),
            'Failed asserting that subclasses can override the after-run lifecycle hook.',
        );
    }

    public function testDefinesFinalConstructorWithoutParameters(): void
    {
        $constructor = new ReflectionMethod(BaseTag::class, '__construct');

        self::assertTrue(
            $constructor->isFinal(),
            'Failed asserting that subclasses cannot replace the constructor.',
        );
        self::assertSame(
            0,
            $constructor->getNumberOfParameters(),
            'Failed asserting that the constructor takes no parameters.',
        );
    }

    public function testSubclassDecidesWhatThemeCanSet(): void
    {
        $tag = new class extends TagBlockWithDefaults {
            #[Override]
            protected function isOpenToTheme(string $name): bool
            {
                return $name !== 'lang';
            }
        };

        self::assertSame(
            "<div class=\"default-class\" title=\"Theme\">\n</div>",
            $tag::tag()
                ->theme(Theme::compose()->with(Part::TABLE, ['lang' => 'en', 'title' => 'Theme']), Part::TABLE)
                ->render(),
            'Theme must not set what the subclass keeps.',
        );
    }

    public function testTagAppliesChildDefaultsAfterInheritedOnes(): void
    {
        $child = new class extends TagBlockWithDefaults {
            #[Override]
            protected function loadDefault(): static
            {
                return parent::loadDefault()
                    ->class('child-class')
                    ->id('child-id');
            }
        };

        self::assertSame(
            <<<HTML
            <div class="default-class child-class" id="child-id">
            </div>
            HTML,
            $child::tag()->render(),
            'Child defaults must build on the inherited ones.',
        );
        self::assertSame(
            <<<HTML
            <div class="default-class">
            </div>
            HTML,
            TagBlockWithDefaults::tag()->render(),
            'Parent defaults must not see those of the child.',
        );
    }

    public function testTagLeavesTemplateOfInputUnset(): void
    {
        self::assertSame(
            '',
            TagInput::tag()->getTemplate(),
            'Default template must apply only when the input renders.',
        );
    }

    public function testThemeAppliesBetweenBeginAndEnd(): void
    {
        $tag = TagBlock::tag()->theme(BaseTagProvider::theme(), Part::TABLE)->title('Own');

        self::assertSame(
            "<div class=\"theme\" title=\"Own\" aria-label=\"theme\">\ncontent\n</div>",
            $tag->begin() . 'content' . TagBlock::end(),
            'Opening tag must have the answers of the theme.',
        );
    }

    public function testThemeAppliesBetweenDefaultsAndSetters(): void
    {
        $theme = Theme::of(
            Part::class,
            static fn(Part $part): array => ['class' => "theme-{$part->name}", 'id' => 'theme-id', 'lang' => 'en'],
        );
        $tag = new class extends TagBlockWithDefaults {
            #[Override]
            protected function loadDefault(): static
            {
                return parent::loadDefault()
                    ->id('default-id')
                    ->lang('es');
            }
        };

        self::assertSame(
            <<<HTML
            <div class="theme-TABLE default-class local-class" id="local-id" lang="en">
            </div>
            HTML,
            $tag::tag()
                ->theme($theme, Part::TABLE)
                ->class('local-class')
                ->id('local-id')
                ->render(),
            'Setters must override the theme, and the theme the defaults.',
        );
    }

    public function testThemeAppliesRecipeOfPart(): void
    {
        $theme = Theme::compose()->with(
            Part::DROPDOWN,
            new Recipe(
                TagInline::class,
                'dropdown',
                static fn(TagInline $tag): TagInline => $tag
                    ->suffix('caret')
                    ->suffixTag(Inline::EM),
            ),
        );

        self::assertSame(
            <<<HTML
            <span class="dropdown">Export</span>
            <em>caret</em>
            HTML,
            TagInline::tag()
                ->theme($theme, Part::DROPDOWN)
                ->content('Export')
                ->render(),
            'Recipe must call the setters of the tag.',
        );
    }

    public function testThemeChangesOnlyWhatRenders(): void
    {
        $tag = TagBlock::tag()->id('own');
        $themed = $tag->theme(BaseTagProvider::theme(), Part::TABLE);

        self::assertNotSame(
            $tag,
            $themed,
            'Theme must be set on a new instance.',
        );
        self::assertSame(
            $themed->render(),
            $themed->render(),
            'Markup must not depend on an earlier call.',
        );
        self::assertSame(
            ['id' => 'own'],
            $themed->getAttributes(),
            'Attributes of the tag must be those of the caller.',
        );
    }

    public function testThemeFillsAttributeRemovedBeforeAReplacement(): void
    {
        $theme = Theme::compose()->with(
            Part::DROPDOWN,
            new Recipe(TagInline::class, ['title' => 'Theme'], static fn(TagInline $tag): TagInline => $tag),
        );

        self::assertSame(
            '<span id="menu" title="Theme"></span>',
            TagInline::tag()
                ->theme($theme, Part::DROPDOWN)
                ->title(null)
                ->replaceAttributes(['id' => 'menu'])
                ->render(),
            'Replacement must discard the removal made before it.',
        );
    }

    /**
     * @param Closure(TagInline): TagInline $configure
     */
    #[DataProviderExternal(BaseTagProvider::class, 'settings')]
    public function testThemeGivesWayToCallerInAnyOrder(Part $part, Closure $configure, string $expected): void
    {
        $tag = TagInline::tag();
        $theme = BaseTagProvider::theme();

        self::assertSame(
            $expected,
            $configure($tag->theme($theme, $part))->render(),
            'Settings made after the theme must win.',
        );
        self::assertSame(
            $expected,
            $configure($tag)->theme($theme, $part)->render(),
            'Settings made before the theme must win.',
        );
    }

    public function testThemeRecipeGivesWayToSettingOfAParentClass(): void
    {
        $theme = Theme::compose()->with(
            Part::DROPDOWN,
            new Recipe(
                TagWithInheritedSetting::class,
                'dropdown',
                static fn(TagWithInheritedSetting $tag): TagWithInheritedSetting => $tag->note('theme'),
            ),
        );
        $tag = TagWithInheritedSetting::tag()->theme($theme, Part::DROPDOWN);

        self::assertSame(
            '<span class="dropdown"></span>theme',
            $tag->render(),
            'Recipe must fill the setting that the caller did not make.',
        );
        self::assertSame(
            '<span class="dropdown"></span>own',
            $tag->note('own')->render(),
            'Setting kept by a parent class must win over the recipe.',
        );
    }

    public function testThemeRecipeGivesWayToSettingWithHooks(): void
    {
        $theme = Theme::compose()->with(
            Part::DROPDOWN,
            new Recipe(
                TagWithHookedSetting::class,
                'dropdown',
                static fn(TagWithHookedSetting $tag): TagWithHookedSetting => $tag->width(3),
            ),
        );
        $tag = TagWithHookedSetting::tag()->theme($theme, Part::DROPDOWN);

        self::assertSame(
            '<span class="dropdown"></span>3',
            $tag->render(),
            'Recipe must fill the setting that the caller did not make.',
        );
        self::assertSame(
            '<span class="dropdown"></span>2',
            $tag->width(2)->render(),
            'Stored value must not go through the hook again.',
        );
    }

    public function testThemeRecipeLeavesSettingWithoutValueAlone(): void
    {
        $theme = Theme::compose()->with(
            Part::DROPDOWN,
            new Recipe(
                TagWithLateSetting::class,
                'dropdown',
                static fn(TagWithLateSetting $tag): TagWithLateSetting => $tag->title('Theme'),
            ),
        );
        $tag = TagWithLateSetting::tag()->theme($theme, Part::DROPDOWN)->content('Export');

        self::assertSame(
            '<span class="dropdown" title="Theme">Export</span>',
            $tag->render(),
            'Setting that nobody gave a value must not be read.',
        );
        self::assertSame(
            '<span class="dropdown" title="Theme">Export</span>!',
            $tag->note('!')->render(),
            'Setting without a default must keep the value of the caller.',
        );
    }

    public function testThemeRecipeSeesTagAsCallerLeftIt(): void
    {
        $theme = Theme::compose()->with(
            Part::DROPDOWN,
            new Recipe(
                TagInline::class,
                ['title' => 'Theme'],
                static fn(TagInline $tag): TagInline => $tag
                    ->addDataAttribute('target', '#' . Enum::normalizeStringValue($tag->getAttribute('id')))
                    ->addDataAttribute('title', Enum::normalizeStringValue($tag->getAttribute('title')))
                    ->content('!'),
            ),
        );

        self::assertSame(
            '<span id="menu" title="Own" data-target="#menu" data-title="Own">Export!</span>',
            TagInline::tag()
                ->theme($theme, Part::DROPDOWN)
                ->id('menu')
                ->title('Own')
                ->content('Export')
                ->render(),
            'Attributes and content must be there when the recipe runs.',
        );
    }

    public function testThemeReplacesPreviousOne(): void
    {
        $theme = Theme::of(Part::class, static fn(Part $part): string => $part->name);

        self::assertSame(
            "<div class=\"DROPDOWN\">\n</div>",
            TagBlock::tag()
                ->theme($theme, Part::TABLE)
                ->theme($theme, Part::DROPDOWN)
                ->render(),
            'Last call must decide the parts.',
        );
    }

    public function testThemesDoNotShareState(): void
    {
        $flowbite = Theme::of(Part::class, static fn(Part $part): string => 'flowbite-field');
        $daisyUi = Theme::of(Part::class, static fn(Part $part): string => 'daisyui-field');

        self::assertSame(
            "<div class=\"flowbite-field\">\n</div>",
            TagBlock::tag()
                ->theme($flowbite, Part::TABLE)
                ->render(),
            'First theme must apply only its own answers.',
        );
        self::assertSame(
            "<div class=\"daisyui-field\">\n</div>",
            TagBlock::tag()
                ->theme($daisyUi, Part::TABLE)
                ->render(),
            'Second theme must apply only its own answers.',
        );
        self::assertSame(
            "<div>\n</div>",
            TagBlock::tag()->render(),
            'Tags without a theme must not change.',
        );
    }

    public function testThrowArgumentCountErrorForArgumentsPassedToTag(): void
    {
        $this->expectException(ArgumentCountError::class);
        $this->expectExceptionMessage(
            Message::TAG_TAKES_NO_ARGUMENTS->getMessage(TagBlock::class),
        );

        TagBlock::tag(['class' => 'value']);
    }

    public function testThrowErrorForAbstractClass(): void
    {
        $this->expectException(Error::class);
        $this->expectExceptionMessage(
            'Cannot instantiate abstract class ' . BaseBlock::class,
        );

        BaseBlock::tag();
    }
}
