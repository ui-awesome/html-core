<?php

declare(strict_types=1);

namespace UIAwesome\Html\Core\Benchmarks\Support;

use BackedEnum;
use Closure;
use InvalidArgumentException;
use LogicException;
use RuntimeException;
use Throwable;
use UIAwesome\Html\Core\Base\BaseTag;
use UIAwesome\Html\Core\Benchmarks\Support\Stub\{
    A,
    Alert,
    ComponentFactory,
    ComponentName,
    ComponentState,
    Container,
    Div,
    FieldInput,
    Hr,
    Img,
    Input,
    InputText,
    Label,
    Li,
    P,
    Span,
    Table,
    Td,
    Theme,
    Tr,
    Ul,
};
use UIAwesome\Html\Core\Config\{Call, ComponentContext, Config, Cookbook, Recipe};
use UIAwesome\Html\Core\Element\{BaseBlock, BaseInline, BaseInput, BaseVoid};
use UIAwesome\Html\Core\Exception\ConfigException;
use UIAwesome\Html\Core\Factory\SimpleFactory;
use UIAwesome\Html\Core\Html;
use UIAwesome\Html\Interop\{Block, Inline, Lists, MetadataVoid, Table as TableTag, Voids};
use UnexpectedValueException;

use function array_column;
use function array_keys;
use function array_reverse;
use function count;
use function get_debug_type;
use function implode;
use function in_array;
use function intdiv;
use function is_array;
use function is_string;
use function sprintf;
use function var_export;

/**
 * Deterministic inputs shared by the Tally and PHPBench suites.
 *
 * Every case is a batch of calls to the public API of the package, built from literals and fixed arithmetic, without
 * randomness or the clock, so each run measures the same work. The elements are the small classes of
 * {@see \UIAwesome\Html\Core\Benchmarks\Support\Stub}, built on the base elements as consumer packages build theirs.
 * The cases weigh the hot path of those packages: creating elements through `tag()`, immutable setter chains and
 * rendering, followed by begin/end rendering, nesting, templates, the `Html` renderer, application-scoped config, the
 * lifecycle hooks and the exceptions that callers can hit. `page` renders 1,000 elements of mixed shapes.
 *
 * The shortest paths have one case each for the work they skip: blocks without attributes, blocks rendered while
 * another block is open, inline and input elements that need the template for a single reason (a custom template, a
 * prefix or suffix, or extra token values), and `tag()` on an abstract class.
 *
 * Each case lists distinct inputs with the exact output each one must return, and repeats them so that the batch does
 * enough work for a stable count. {@see verify()} runs the batch once, outside the measured region, and compares every
 * output, so a benchmark cannot silently measure an error path. {@see unchecked()} gives the cases listed by
 * {@see checksUtf8()} their own copy of every string, so that each call pays for the UTF-8 check.
 */
final class Corpus
{
    /**
     * @var array<string, array{string, int}> Operation and number of repetitions of each case, keyed by its name.
     */
    private const array CASES = [
        'tag-create' => ['tag-create', 40],
        'tag-defaults' => ['tag-defaults', 25],
        'factory-create' => ['factory-create', 30],
        'chain-block' => ['chain-block', 25],
        'chain-inline' => ['chain-inline', 25],
        'chain-input' => ['chain-input', 25],
        'chain-void' => ['chain-void', 25],
        'chain-global-attributes' => ['chain-global-attributes', 25],
        'chain-attributes' => ['chain-attributes', 25],
        'render-block' => ['render', 50],
        'render-inline' => ['render', 50],
        'render-input' => ['render', 50],
        'render-void' => ['render', 50],
        'render-block-plain' => ['render', 50],
        'render-block-inside-begin' => ['render-inside-begin', 25],
        'begin-end' => ['begin-end', 40],
        'begin-end-nested' => ['begin-end-nested', 25],
        'nested-children' => ['nested-children', 10],
        'template-variations' => ['render', 50],
        'template-token-values' => ['render', 50],
        'template-custom' => ['render', 50],
        'template-prefix-suffix' => ['render', 50],
        'template-default-token-values' => ['render', 50],
        'html-element' => ['html-element', 40],
        'html-inline' => ['html-inline', 50],
        'html-void' => ['html-void', 50],
        'html-begin-end' => ['html-begin-end', 40],
        'config-context' => ['config-context', 40],
        'config-recipe' => ['config-recipe', 40],
        'config-apply' => ['config-apply', 20],
        'config-apply-non-strict' => ['config-apply', 20],
        'config-create' => ['config-create', 20],
        'events-default-hooks' => ['render', 50],
        'events-custom-hooks' => ['render', 50],
        'exception-config' => ['exception', 20],
        'exception-begin-end' => ['exception', 40],
        'exception-abstract-tag' => ['exception', 40],
        'page' => ['page', 1],
        'nesting-deep-content' => ['nesting-deep-content', 2],
        'nesting-deep-begin-end' => ['begin-end-nested', 2],
    ];

    /**
     * @var list<string> Cases whose calls check UTF-8 validity of their strings, so each call needs its own copy.
     */
    private const array UTF8_CHECKED = [
        'config-apply',
        'config-apply-non-strict',
        'config-context',
        'config-create',
        'config-recipe',
        'page',
    ];

    /**
     * Builds the batch of a case: its distinct inputs, repeated.
     *
     * @param string $case Case name from {@see caseNames()}.
     *
     * @throws InvalidArgumentException if the name is unknown.
     *
     * @return list<mixed> Inputs, one per call.
     */
    public static function batch(string $case): array
    {
        return self::repeat(array_column(self::pairs($case), 0), self::definition($case)[1]);
    }

    /**
     * @return list<string> Names of the cases, in a stable order.
     */
    public static function caseNames(): array
    {
        return array_keys(self::CASES);
    }

    /**
     * Returns whether the calls of a case check UTF-8 validity of their strings, so each call needs its own copy.
     *
     * A successful UTF-8 check by PCRE marks the string instance, and later checks of that instance return at once. In
     * this package, the component, qualifier and state names of `ComponentContext`, the method of `Call` and the name
     * of `Recipe` are checked, so the cases that create contexts, calls or recipes from their batch are listed. The
     * element setters are not: `CSSClass::add()`, which the class setters call, checks only class names split out of
     * a list, which are new strings on every call, and enum values. A Tally count of every case with fresh strings and
     * with fresh strings already marked as checked showed the difference in these cases only.
     *
     * @param string $case Case name from {@see caseNames()}.
     */
    public static function checksUtf8(string $case): bool
    {
        return in_array($case, self::UTF8_CHECKED, true);
    }

    /**
     * Runs the batch of a case through the public API.
     *
     * @param string $case Case name from {@see caseNames()}.
     * @param list<mixed> $batch Batch from {@see batch()} or {@see unchecked()}.
     *
     * @throws InvalidArgumentException if the name is unknown.
     *
     * @return list<mixed> Output of every call, in the order of the batch.
     */
    public static function run(string $case, array $batch): array
    {
        return match (self::definition($case)[0]) {
            'begin-end' => self::renderBeginEnd($batch),
            'begin-end-nested' => self::renderNestedBeginEnd($batch),
            'chain-attributes' => self::buildAttributeChains($batch),
            'chain-block' => self::buildBlockChains($batch),
            'chain-global-attributes' => self::buildGlobalAttributeChains($batch),
            'chain-inline' => self::buildInlineChains($batch),
            'chain-input' => self::buildInputChains($batch),
            'chain-void' => self::buildVoidChains($batch),
            'config-apply' => self::applyConfigs($batch),
            'config-context' => self::createContexts($batch),
            'config-create' => self::createFromConfigs($batch),
            'config-recipe' => self::createRecipes($batch),
            'exception' => self::catchExceptions($batch),
            'factory-create' => self::createWithFactory($batch),
            'html-begin-end' => self::renderHtmlBeginEnd($batch),
            'html-element' => self::renderHtmlElements($batch),
            'html-inline' => self::renderHtmlInline($batch),
            'html-void' => self::renderHtmlVoid($batch),
            'nested-children' => self::renderCards($batch),
            'nesting-deep-content' => self::renderNestedContent($batch),
            'page' => self::renderPages($batch),
            'render' => self::renderElements($batch),
            'render-inside-begin' => self::renderInsideBegin($batch),
            'tag-create' => self::createTags($batch),
            default => self::createTagsWithDefaults($batch),
        };
    }

    /**
     * Returns a copy of a batch whose strings no UTF-8 check has seen.
     *
     * Writing a byte back makes a new string instance; assignment, concatenation and `str_repeat()` can return the same
     * instance or keep the mark. Array keys, enums and objects are kept as they are.
     *
     * @param list<mixed> $batch Batch from {@see batch()}.
     *
     * @return list<mixed> Copy with the same values.
     */
    public static function unchecked(array $batch): array
    {
        foreach ($batch as $index => $input) {
            $batch[$index] = self::copyStrings($input);
        }

        return $batch;
    }

    /**
     * Checks that every call of the batch returns the output the case was written for.
     *
     * @param string $case Case name from {@see caseNames()}.
     * @param list<mixed> $batch Batch from {@see batch()}.
     *
     * @throws InvalidArgumentException if the name is unknown.
     * @throws UnexpectedValueException if an output differs from the expected one.
     */
    public static function verify(string $case, array $batch): void
    {
        $expected = self::repeat(array_column(self::pairs($case), 1), self::definition($case)[1]);
        $actual = self::run($case, $batch);

        if ($actual === $expected) {
            return;
        }

        foreach ($expected as $index => $output) {
            $result = $actual[$index] ?? null;

            if ($result !== $output) {
                throw new UnexpectedValueException(
                    sprintf(
                        'Case "%s" call %d must return %s, got %s.',
                        $case,
                        $index,
                        var_export($output, true),
                        var_export($result, true),
                    ),
                );
            }
        }

        throw new UnexpectedValueException(
            sprintf(
                'Case "%s" must return %d outputs, got %d.',
                $case,
                count($expected),
                count($actual),
            ),
        );
    }

    /**
     * Applies the theme recipes of a context to elements, as design-system integrations do before local overrides.
     *
     * @param list<mixed> $batch Inputs of `config-apply` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    private static function applyConfigs(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{BaseTag, Config, string|ComponentName, string|null, string|null, list<string>} $item */
            [$element, $config, $component, $variant, $size, $states] = $item;

            $results[] = $element
                ->config($config, new ComponentContext($component, $variant, $size, states: $states))
                ->render();
        }

        return $results;
    }

    /**
     * Pairs of prebuilt block elements and their content, rendered with begin/end, one of them with custom hooks.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function beginEnd(): array
    {
        $button = '<button class="btn-close" type="button" aria-label="Close"></button>';

        return [
            [
                [
                    Div::tag()->class('container'),
                    'Content',
                ],
                "<div class=\"container\">\nContent\n</div>",
            ],
            [
                [
                    Ul::tag()->class('nav'),
                    '<li>Home</li>',
                ],
                "<ul class=\"nav\">\n<li>Home</li>\n</ul>",
            ],
            [
                [
                    Table::tag()->class('table'),
                    '<tr><td>1</td></tr>',
                ],
                "<table class=\"table\">\n<tr><td>1</td></tr>\n</table>",
            ],
            [
                [
                    Alert::tag()
                        ->class('alert alert-info')
                        ->dismissible(true),
                    'Saved.',
                ],
                "<div class=\"alert alert-info\">\nSaved.\n{$button}\n</div>",
            ],
            [
                [
                    Li::tag()->class('list-group-item'),
                    'Item',
                ],
                "<li class=\"list-group-item\">\nItem\n</li>",
            ],
            [
                [
                    Container::tag()->id('main'),
                    '<p>Main</p>',
                ],
                "<div class=\"container\" id=\"main\">\n<p>Main</p>\n</div>",
            ],
        ];
    }

    /**
     * Pairs of prebuilt block elements nested five, four and three levels deep with begin/end, one of them with custom
     * hooks.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function beginEndNested(): array
    {
        $button = '<button class="btn-close" type="button" aria-label="Close"></button>';

        return [
            [
                [
                    [
                        Div::tag()->class('container'),
                        Div::tag()->class('row'),
                        Div::tag()->class('col-md-6'),
                        Div::tag()->class('card'),
                        Div::tag()->class('card-body'),
                    ],
                    'Body',
                ],
                "<div class=\"container\">\n<div class=\"row\">\n<div class=\"col-md-6\">\n<div class=\"card\">\n"
                . "<div class=\"card-body\">\nBody\n</div>\n</div>\n</div>\n</div>\n</div>",
            ],
            [
                [
                    [
                        Ul::tag()->class('nav'),
                        Li::tag()->class('nav-item'),
                        Ul::tag()->class('submenu'),
                        Li::tag()->class('submenu-item'),
                    ],
                    '<a href="#">Leaf</a>',
                ],
                "<ul class=\"nav\">\n<li class=\"nav-item\">\n<ul class=\"submenu\">\n<li class=\"submenu-item\">\n"
                . "<a href=\"#\">Leaf</a>\n</li>\n</ul>\n</li>\n</ul>",
            ],
            [
                [
                    [
                        Table::tag()->class('table'),
                        Tr::tag(),
                        Td::tag()->class('cell'),
                    ],
                    'Cell',
                ],
                "<table class=\"table\">\n<tr>\n<td class=\"cell\">\nCell\n</td>\n</tr>\n</table>",
            ],
            [
                [
                    [
                        Div::tag()->class('wrapper'),
                        Alert::tag()
                            ->class('alert')
                            ->dismissible(true),
                        Div::tag()->class('alert-body'),
                    ],
                    'Inner',
                ],
                "<div class=\"wrapper\">\n<div class=\"alert\">\n<div class=\"alert-body\">\nInner\n</div>\n{$button}\n"
                . "</div>\n</div>",
            ],
        ];
    }

    /**
     * Replaces, merges, adds and removes attributes of a block element through the attribute methods, then renders it.
     *
     * @param list<mixed> $batch Inputs of `chain-attributes` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    private static function buildAttributeChains(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{mixed[], mixed[], string, mixed, string, string} $item */
            [$replace, $merge, $key, $value, $remove, $content] = $item;

            $results[] = Div::tag()
                ->replaceAttributes($replace)
                ->attributes($merge)
                ->addAttribute($key, $value)
                ->removeAttribute($remove)
                ->content($content)
                ->render();
        }

        return $results;
    }

    /**
     * Builds block elements with a chain of eight setters and renders them.
     *
     * @param list<mixed> $batch Inputs of `chain-block` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    private static function buildBlockChains(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{string, string, mixed[], mixed[], string, string, string} $item */
            [$id, $class, $data, $aria, $role, $content, $html] = $item;

            $results[] = Div::tag()
                ->id($id)
                ->class($class)
                ->dataAttributes($data)
                ->ariaAttributes($aria)
                ->role($role)
                ->content($content)
                ->html($html)
                ->render();
        }

        return $results;
    }

    /**
     * Builds block elements with every global attribute setter, most of them validated, and renders them.
     *
     * @param list<mixed> $batch Inputs of `chain-global-attributes` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    private static function buildGlobalAttributeChains(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{
             *     string,
             *     string,
             *     bool,
             *     bool,
             *     string,
             *     string,
             *     bool,
             *     mixed[]|string,
             *     int,
             *     string,
             *     bool,
             *     mixed[],
             *     string,
             * } $item
             */
            [
                $accesskey,
                $dir,
                $draggable,
                $hidden,
                $lang,
                $role,
                $spellcheck,
                $style,
                $tabindex,
                $title,
                $translate,
                $events,
                $content,
            ] = $item;

            $results[] = Div::tag()
                ->accesskey($accesskey)
                ->dir($dir)
                ->draggable($draggable)
                ->hidden($hidden)
                ->lang($lang)
                ->role($role)
                ->spellcheck($spellcheck)
                ->style($style)
                ->tabIndex($tabindex)
                ->title($title)
                ->translate($translate)
                ->events($events)
                ->content($content)
                ->render();
        }

        return $results;
    }

    /**
     * Builds links with an icon prefix, a suffix and a template, and renders them.
     *
     * @param list<mixed> $batch Inputs of `chain-inline` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    private static function buildInlineChains(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{string, string, string, string, string, string, mixed[], string} $item */
            [$href, $class, $content, $prefix, $icon, $suffix, $suffixAttributes, $template] = $item;

            $results[] = A::tag()
                ->href($href)
                ->class($class)
                ->content($content)
                ->prefix($prefix)
                ->prefixTag(Inline::I)
                ->prefixClass($icon)
                ->suffix($suffix)
                ->suffixTag(Inline::SPAN)
                ->suffixAttributes($suffixAttributes)
                ->template($template)
                ->render();
        }

        return $results;
    }

    /**
     * Builds text inputs with a label prefix and a chain of setters, and renders them.
     *
     * @param list<mixed> $batch Inputs of `chain-input` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    private static function buildInputChains(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{string, string, string, string, string, string, string} $item */
            [$id, $name, $value, $placeholder, $class, $describedBy, $label] = $item;

            $results[] = InputText::tag()
                ->id($id)
                ->name($name)
                ->value($value)
                ->placeholder($placeholder)
                ->class($class)
                ->required(true)
                ->form('profile')
                ->addAriaAttribute('describedby', $describedBy)
                ->prefix($label)
                ->prefixTag(Inline::LABEL)
                ->prefixAttributes(['for' => $id, 'class' => 'form-label'])
                ->render();
        }

        return $results;
    }

    /**
     * Builds images with a chain of setters and renders them.
     *
     * @param list<mixed> $batch Inputs of `chain-void` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    private static function buildVoidChains(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{string, string, int, int, string} $item */
            [$src, $alt, $width, $height, $class] = $item;

            $results[] = Img::tag()
                ->src($src)
                ->alt($alt)
                ->width($width)
                ->height($height)
                ->class($class)
                ->addAttribute('loading', 'lazy')
                ->addAttribute('decoding', 'async')
                ->render();
        }

        return $results;
    }

    /**
     * Runs calls that throw, and keeps the class and message of each exception.
     *
     * @param list<mixed> $batch Inputs of `exception` cases.
     *
     * @return list<array{string, string}> Exception class and message of each call.
     */
    private static function catchExceptions(array $batch): array
    {
        $results = [];

        foreach ($batch as $call) {
            /** @var Closure(): mixed $call */
            try {
                $call();

                $results[] = [
                    '',
                    'No exception.',
                ];
            } catch (Throwable $exception) {
                $results[] = [$exception::class, $exception->getMessage()];
            }
        }

        return $results;
    }

    /**
     * Pairs of attribute arrays replaced, merged with nested `data`, `aria`, `class` and `style` values, extended by
     * one key and reduced by another.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function chainAttributes(): array
    {
        return [
            [
                [
                    [
                        'id' => 'panel-1',
                        'class' => 'panel',
                    ],
                    [
                        'data-state' => 'open',
                        'title' => 'Panel',
                    ],
                    'role',
                    'tabpanel',
                    'title',
                    'Panel body',
                ],
                "<div class=\"panel\" id=\"panel-1\" role=\"tabpanel\" data-state=\"open\">\nPanel body\n</div>",
            ],
            [
                [
                    [
                        'id' => 'row-2',
                        'class' => 'row',
                    ],
                    [
                        'data' => [
                            'index' => 2,
                            'kind' => 'odd',
                        ],
                        'hidden' => true,
                    ],
                    'aria-selected',
                    'true',
                    'hidden',
                    'Row 2',
                ],
                "<div class=\"row\" id=\"row-2\" data-index=\"2\" data-kind=\"odd\" aria-selected=\"true\">\nRow 2\n</div>",
            ],
            [
                [
                    ['class' => 'list-group-item'],
                    [
                        'id' => 'item-3',
                        'tabindex' => 0,
                    ],
                    'data-id',
                    3,
                    'tabindex',
                    'Item <3>',
                ],
                "<div class=\"list-group-item\" id=\"item-3\" data-id=\"3\">\nItem &lt;3&gt;\n</div>",
            ],
            [
                [
                    ['id' => 'nav'],
                    [
                        'class' => [
                            'nav',
                            'flex-column',
                        ],
                        'style' => ['width' => '240px'],
                    ],
                    'aria-orientation',
                    'vertical',
                    'id',
                    'Navigation',
                ],
                "<div class=\"nav flex-column\" style='width: 240px;' aria-orientation=\"vertical\">\nNavigation\n</div>",
            ],
            [
                [
                    [
                        'id' => 'cart',
                        'class' => 'offcanvas',
                    ],
                    [
                        'aria' => [
                            'labelledby' => 'cart-title',
                            'modal' => true,
                        ],
                    ],
                    'data-bs-scroll',
                    'true',
                    'class',
                    'Cart is empty',
                ],
                "<div id=\"cart\" aria-labelledby=\"cart-title\" aria-modal=\"true\" data-bs-scroll=\"true\">\n"
                . "Cart is empty\n</div>",
            ],
        ];
    }

    /**
     * Pairs of block elements with an ID, classes, `data` and `aria` attributes, a role, encoded content and raw HTML.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function chainBlock(): array
    {
        return [
            [
                [
                    'card-1',
                    'card shadow-sm',
                    ['id' => 1],
                    ['labelledby' => 'card-1-title'],
                    'region',
                    'Intro & summary',
                    '<p>Body</p>',
                ],
                '<div class="card shadow-sm" id="card-1" role="region" data-id="1" aria-labelledby="card-1-title">'
                . "\nIntro &amp; summary<p>Body</p>\n</div>",
            ],
            [
                [
                    'alert-2',
                    'alert alert-warning d-flex',
                    ['dismiss' => 'alert'],
                    ['live' => 'assertive'],
                    'alert',
                    'Disk almost full',
                    '<a href="/storage">Free space</a>',
                ],
                '<div class="alert alert-warning d-flex" id="alert-2" role="alert" data-dismiss="alert"'
                . " aria-live=\"assertive\">\nDisk almost full<a href=\"/storage\">Free space</a>\n</div>",
            ],
            [
                [
                    'sidebar',
                    'col-md-3 sidebar',
                    [
                        'state' => 'open',
                        'width' => 280,
                    ],
                    ['label' => 'Sidebar'],
                    'complementary',
                    '',
                    '<nav>Links</nav>',
                ],
                '<div class="col-md-3 sidebar" id="sidebar" role="complementary" data-state="open" data-width="280"'
                . " aria-label=\"Sidebar\">\n<nav>Links</nav>\n</div>",
            ],
            [
                [
                    'toast-4',
                    'toast fade show',
                    [
                        'autohide' => 'false',
                        'delay' => 5000,
                    ],
                    [
                        'live' => 'polite',
                        'atomic' => 'true',
                    ],
                    'status',
                    'Saved at 10:42',
                    '',
                ],
                '<div class="toast fade show" id="toast-4" role="status" data-autohide="false" data-delay="5000"'
                . " aria-live=\"polite\" aria-atomic=\"true\">\nSaved at 10:42\n</div>",
            ],
            [
                [
                    'modal-5',
                    'modal-dialog modal-dialog-centered',
                    ['backdrop' => 'static'],
                    [
                        'modal' => 'true',
                        'labelledby' => 'modal-5-title',
                    ],
                    'dialog',
                    'Confirm the "delete" action',
                    '<button>OK</button>',
                ],
                '<div class="modal-dialog modal-dialog-centered" id="modal-5" role="dialog" data-backdrop="static"'
                . " aria-modal=\"true\" aria-labelledby=\"modal-5-title\">\nConfirm the \"delete\" action"
                . "<button>OK</button>\n</div>",
            ],
            [
                [
                    'résumé',
                    'profile carte-blanche',
                    ['lang' => 'fr'],
                    ['label' => 'Résumé de profil'],
                    'article',
                    'Été à Montréal',
                    '',
                ],
                '<div class="profile carte-blanche" id="résumé" role="article" data-lang="fr"'
                . " aria-label=\"Résumé de profil\">\nÉté à Montréal\n</div>",
            ],
        ];
    }

    /**
     * Pairs of block elements built with every global attribute setter: booleans, strings, enumerated values checked
     * against their allowed values, `style` arrays and strings, and event handlers.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function chainGlobalAttributes(): array
    {
        return [
            [
                [
                    's',
                    'ltr',
                    false,
                    false,
                    'en',
                    'search',
                    false,
                    [
                        'display' => 'flex',
                        'gap' => '1rem',
                    ],
                    0,
                    'Search the site',
                    true,
                    ['submit' => 'return validate(this)'],
                    'Search',
                ],
                "<div title=\"Search the site\" role=\"search\" tabindex=\"0\" style='display: flex; gap: 1rem;'"
                . ' accesskey="s" dir="ltr" draggable="false" lang="en" spellcheck="false" translate="yes"'
                . " onsubmit=\"return validate(this)\">\nSearch\n</div>",
            ],
            [
                [
                    'm',
                    'rtl',
                    true,
                    false,
                    'ar',
                    'menu',
                    false,
                    'color: #333;',
                    -1,
                    'القائمة',
                    false,
                    [
                        'click' => 'toggle()',
                        'keydown' => 'onKey(event)',
                    ],
                    'القائمة الرئيسية',
                ],
                "<div title=\"القائمة\" role=\"menu\" tabindex=\"-1\" style='color: #333;' accesskey=\"m\" dir=\"rtl\""
                . ' draggable="true" lang="ar" spellcheck="false" translate="no" onclick="toggle()"'
                . " onkeydown=\"onKey(event)\">\nالقائمة الرئيسية\n</div>",
            ],
            [
                [
                    'h',
                    'auto',
                    false,
                    true,
                    'en-GB',
                    'note',
                    true,
                    [
                        'margin-top' => '0',
                        'opacity' => 0.5,
                    ],
                    2,
                    "Tom's note",
                    true,
                    [],
                    'Hidden note',
                ],
                "<div title=\"Tom&apos;s note\" role=\"note\" tabindex=\"2\" style='margin-top: 0; opacity: 0.5;'"
                . ' accesskey="h" dir="auto" draggable="false" hidden lang="en-GB" spellcheck="true" translate="yes">'
                . "\nHidden note\n</div>",
            ],
            [
                [
                    'k',
                    'ltr',
                    true,
                    false,
                    'ja',
                    'listitem',
                    false,
                    ['font-weight' => 'bold'],
                    3,
                    '日本語',
                    false,
                    ['dragstart' => 'drag(event)'],
                    'ドラッグ',
                ],
                "<div title=\"日本語\" role=\"listitem\" tabindex=\"3\" style='font-weight: bold;' accesskey=\"k\""
                . ' dir="ltr" draggable="true" lang="ja" spellcheck="false" translate="no"'
                . " ondragstart=\"drag(event)\">\nドラッグ\n</div>",
            ],
            [
                [
                    'd',
                    'ltr',
                    false,
                    false,
                    'de',
                    'region',
                    true,
                    [],
                    1,
                    'Größe & Gewicht',
                    true,
                    [
                        'mouseenter' => 'show()',
                        'mouseleave' => 'hide()',
                    ],
                    'Übersicht',
                ],
                '<div title="Größe &amp; Gewicht" role="region" tabindex="1" accesskey="d" dir="ltr"'
                . ' draggable="false" lang="de" spellcheck="true" translate="yes" onmouseenter="show()"'
                . " onmouseleave=\"hide()\">\nÜbersicht\n</div>",
            ],
        ];
    }

    /**
     * Pairs of links with an icon prefix and a suffix, rendered through six templates.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function chainInline(): array
    {
        return [
            [
                [
                    '/',
                    'nav-link active',
                    'Home',
                    '',
                    'bi bi-house',
                    '3',
                    ['class' => 'badge'],
                    '{prefix}{tag}{suffix}',
                ],
                '<i class="bi bi-house"></i><a class="nav-link active" href="/">Home</a><span class="badge">3</span>',
            ],
            [
                [
                    '/inbox',
                    'nav-link',
                    'Inbox',
                    'New',
                    'visually-hidden',
                    '12',
                    [
                        'class' => 'badge rounded-pill',
                        'aria-label' => '12 unread',
                    ],
                    "{prefix}\n{tag}\n{suffix}",
                ],
                "<i class=\"visually-hidden\">New</i>\n<a class=\"nav-link\" href=\"/inbox\">Inbox</a>\n"
                . '<span class="badge rounded-pill" aria-label="12 unread">12</span>',
            ],
            [
                [
                    '/settings',
                    'dropdown-item',
                    'Settings & privacy',
                    '',
                    'bi bi-gear',
                    'Ctrl+,',
                    ['class' => 'shortcut text-muted'],
                    "{prefix}{tag}\n{suffix}",
                ],
                '<i class="bi bi-gear"></i><a class="dropdown-item" href="/settings">Settings &amp; privacy</a>'
                . "\n<span class=\"shortcut text-muted\">Ctrl+,</span>",
            ],
            [
                [
                    'https://example.com/docs?page=2&lang=en',
                    'link-secondary',
                    'Documentation',
                    '',
                    'bi bi-box-arrow-up-right',
                    'external',
                    ['class' => 'visually-hidden'],
                    '<li class="nav-item">\n{prefix}{tag}{suffix}\n</li>',
                ],
                "<li class=\"nav-item\">\n<i class=\"bi bi-box-arrow-up-right\"></i>"
                . '<a class="link-secondary" href="https://example.com/docs?page=2&amp;lang=en">Documentation</a>'
                . "<span class=\"visually-hidden\">external</span>\n</li>",
            ],
            [
                ['#top', 'back-to-top', 'Back to top', '↑', 'arrow', 'Esc', ['class' => 'kbd'], '{tag}'],
                '<a class="back-to-top" href="#top">Back to top</a>',
            ],
            [
                [
                    '/café',
                    'nav-link lien-été',
                    'Café crème',
                    '',
                    'bi bi-cup-hot',
                    'nouveau',
                    [
                        'class' => 'badge',
                        'lang' => 'fr',
                    ],
                    "{prefix}\r\n{tag}\r\n{suffix}",
                ],
                "<i class=\"bi bi-cup-hot\"></i>\n<a class=\"nav-link lien-été\" href=\"/café\">Café crème</a>\n"
                . '<span class="badge" lang="fr">nouveau</span>',
            ],
        ];
    }

    /**
     * Pairs of text inputs with an ID, a name, a value, a placeholder, classes, an `aria` reference and a label.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function chainInput(): array
    {
        $pairs = [];

        $inputs = [
            [
                'email',
                'User[email]',
                'ana@example.com',
                'name@example.com',
                'form-control',
                'Email address',
            ],
            [
                'password',
                'User[password]',
                '',
                'Password',
                'form-control form-control-lg',
                'Password',
            ],
            [
                'first-name',
                'User[firstName]',
                'Ana',
                'First name',
                'form-control',
                'First name',
            ],
            [
                'city',
                'Address[city]',
                'São Paulo',
                'City',
                'form-control is-valid',
                'City',
            ],
            [
                'coupon',
                'Order[coupon]',
                'SAVE"10"',
                'Coupon & code',
                'form-control text-uppercase',
                'Coupon',
            ],
            [
                'phone',
                'Contact[phone]',
                '+1 555 0100',
                '+1 555 0100',
                'form-control',
                'Phone',
            ],
        ];

        foreach ($inputs as [$id, $name, $value, $placeholder, $class, $label]) {
            $encodedValue = match ($value) {
                '' => '',
                'SAVE"10"' => ' value="SAVE&quot;10&quot;"',
                default => " value=\"{$value}\"",
            };

            $encodedPlaceholder = $placeholder === 'Coupon & code' ? 'Coupon &amp; code' : $placeholder;

            $pairs[] = [
                [
                    $id,
                    $name,
                    $value,
                    $placeholder,
                    $class,
                    "{$id}-help",
                    $label,
                ],
                "<label class=\"form-label\" for=\"{$id}\">{$label}</label>\n"
                . "<input class=\"{$class}\" id=\"{$id}\" name=\"{$name}\" type=\"text\"{$encodedValue} form=\"profile\""
                . " placeholder=\"{$encodedPlaceholder}\" required aria-describedby=\"{$id}-help\">",
            ];
        }

        return $pairs;
    }

    /**
     * Pairs of images with a source, alternative text, dimensions and classes, some of them to encode.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function chainVoid(): array
    {
        return [
            [
                [
                    '/media/hero.webp',
                    'Mountains at dawn',
                    1200,
                    600,
                    'img-fluid rounded',
                ],
                '<img class="img-fluid rounded" src="/media/hero.webp" alt="Mountains at dawn" width="1200"'
                . ' height="600" loading="lazy" decoding="async">',
            ],
            [
                [
                    '/media/avatar-7.png',
                    'Ana & Bo',
                    48,
                    48,
                    'rounded-circle',
                ],
                '<img class="rounded-circle" src="/media/avatar-7.png" alt="Ana &amp; Bo" width="48" height="48"'
                . ' loading="lazy" decoding="async">',
            ],
            [
                [
                    'https://cdn.example.com/p/12.jpg?w=320&h=180',
                    'Product 12',
                    320,
                    180,
                    'card-img-top',
                ],
                '<img class="card-img-top" src="https://cdn.example.com/p/12.jpg?w=320&amp;h=180" alt="Product 12"'
                . ' width="320" height="180" loading="lazy" decoding="async">',
            ],
            [
                [
                    '/media/logo.svg',
                    'Logo',
                    120, 40,
                    'navbar-brand-logo',
                ],
                '<img class="navbar-brand-logo" src="/media/logo.svg" alt="Logo" width="120" height="40"'
                . ' loading="lazy" decoding="async">',
            ],
            [
                [
                    '/media/chart.png',
                    'Sales "Q4"',
                    640,
                    360,
                    'img-thumbnail',
                ],
                '<img class="img-thumbnail" src="/media/chart.png" alt="Sales &quot;Q4&quot;" width="640"'
                . ' height="360" loading="lazy" decoding="async">',
            ],
            [
                [
                    '/media/été.jpg',
                    'Plage en été',
                    800,
                    533,
                    'figure-img img-fluid',
                ],
                '<img class="figure-img img-fluid" src="/media/été.jpg" alt="Plage en été" width="800" height="533"'
                . ' loading="lazy" decoding="async">',
            ],
        ];
    }

    /**
     * Returns the application-scoped config of the corpus: the {@see Theme} recipes and the {@see ComponentFactory}.
     *
     * @param bool $strict Whether unavailable methods must fail instead of being skipped.
     */
    private static function config(bool $strict): Config
    {
        return new Config(new Theme(), factory: new ComponentFactory(), strict: $strict);
    }

    /**
     * Pairs of prebuilt elements configured with the strict theme recipes of a component context: variants, sizes,
     * states and a component without recipes.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function configApply(): array
    {
        $config = self::config(true);

        return [
            [
                [
                    Span::tag()->content('New'),
                    $config,
                    'badge',
                    'primary',
                    null,
                    ['pill'],
                ],
                '<span class="badge text-bg-primary rounded-pill">New</span>',
            ],
            [
                [
                    Alert::tag()->content('Low disk space.'),
                    $config,
                    'alert',
                    'warning',
                    null,
                    ['dismissible'],
                ],
                "<div class=\"alert alert-warning alert-dismissible\" role=\"alert\">\nLow disk space.\n"
                . "<button class=\"btn-close\" type=\"button\" aria-label=\"Close\"></button>\n</div>",
            ],
            [
                [
                    A::tag()
                        ->href('/checkout')
                        ->content('Checkout'),
                    $config,
                    'button',
                    'success',
                    'lg',
                    ['active'],
                ],
                '<a class="btn btn-success btn-lg active" href="/checkout" role="button" aria-pressed="true">Checkout</a>',
            ],
            [
                [
                    InputText::tag()
                        ->id('email')
                        ->name('email')
                        ->prefix('Email'),
                    $config,
                    'field.control.text',
                    null,
                    'sm',
                    ['invalid'],
                ],
                "<label class=\"form-label\">Email</label>\n<input class=\"form-control form-control-sm is-invalid\""
                . ' id="email" name="email" type="text" aria-invalid="true">',
            ],
            [
                [
                    Span::tag()->content('9'),
                    $config,
                    ComponentName::BADGE,
                    null,
                    null,
                    [],
                ],
                '<span class="badge text-bg-secondary">9</span>',
            ],
            [
                [
                    Div::tag()->content('Plain'),
                    $config,
                    'card',
                    null,
                    null,
                    [],
                ],
                "<div>\nPlain\n</div>",
            ],
        ];
    }

    /**
     * Pairs of prebuilt elements configured with non-strict recipes, which skip the calls an element does not have.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function configApplyNonStrict(): array
    {
        $config = self::config(false);

        return [
            [
                [
                    Alert::tag()->content('Maintenance tonight.'),
                    $config,
                    'notice',
                    null,
                    null,
                    [],
                ],
                "<div class=\"notice\">\nMaintenance tonight.\n"
                . "<button class=\"btn-close\" type=\"button\" aria-label=\"Close\"></button>\n</div>",
            ],
            [
                [
                    A::tag()->content('Read more'),
                    $config,
                    ComponentName::NOTICE,
                    null,
                    null,
                    [],
                ],
                '<a class="notice" href="#notices">Read more</a>',
            ],
            [
                [
                    Span::tag()->content('Info'),
                    $config,
                    'notice',
                    null,
                    null,
                    [],
                ],
                '<span class="notice">Info</span>',
            ],
            [
                [
                    Div::tag()->content('Box'),
                    $config,
                    'notice',
                    null,
                    null,
                    [],
                ],
                "<div class=\"notice\">\nBox\n</div>",
            ],
            [
                [
                    Span::tag()->content('Beta'),
                    $config,
                    'badge',
                    'info',
                    null,
                    [],
                ],
                '<span class="badge text-bg-info">Beta</span>',
            ],
            [
                [
                    InputText::tag()->id('n'),
                    $config,
                    'notice',
                    null,
                    null,
                    [],
                ],
                '<input class="notice" id="n" type="text">',
            ],
        ];
    }

    /**
     * Pairs of component contexts built from strings and string-backed enums, with qualifiers, states and metadata.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function configContext(): array
    {
        return [
            [
                [
                    'badge',
                    'primary',
                    null,
                    null,
                    ['pill'],
                    [],
                ],
                [
                    'badge',
                    'primary',
                    null,
                    null,
                    ['pill'],
                    [],
                    false,
                ],
            ],
            [
                [
                    ComponentName::ALERT,
                    'warning',
                    null,
                    'dark',
                    [ComponentState::DISMISSIBLE],
                    ['icon' => 'bell'],
                ],
                [
                    'alert',
                    'warning',
                    null,
                    'dark',
                    ['dismissible'],
                    ['icon' => 'bell'],
                    false,
                ],
            ],
            [
                [
                    'field.control.text',
                    null,
                    'lg',
                    null,
                    ['invalid', 'active'],
                    [
                        'form' => 'profile',
                        'attribute' => 'email',
                    ],
                ],
                [
                    'field.control.text',
                    null,
                    'lg',
                    null,
                    ['invalid', 'active'],
                    [
                        'form' => 'profile',
                        'attribute' => 'email',
                    ],
                    true,
                ],
            ],
            [
                [
                    ComponentName::BUTTON,
                    'outline-secondary',
                    'sm',
                    'light',
                    [ComponentState::ACTIVE],
                    [],
                ],
                [
                    'button',
                    'outline-secondary',
                    'sm',
                    'light',
                    ['active'],
                    [],
                    true,
                ],
            ],
            [
                [
                    'navbar.brand',
                    'dark',
                    null,
                    'dark',
                    [],
                    ['href' => '/'],
                ],
                [
                    'navbar.brand',
                    'dark',
                    null,
                    'dark',
                    [],
                    ['href' => '/'],
                    false,
                ],
            ],
            [
                [
                    'menu.item.link',
                    'subtle',
                    'md',
                    null,
                    [
                        'active',
                        'disabled',
                        'expanded',
                    ], ['index' => 3],
                ],
                [
                    'menu.item.link',
                    'subtle',
                    'md',
                    null,
                    [
                        'active',
                        'disabled',
                        'expanded',
                    ],
                    ['index' => 3],
                    true,
                ],
            ],
        ];
    }

    /**
     * Pairs of component contexts whose elements the config creates through its component factory and configures.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function configCreate(): array
    {
        $config = self::config(true);

        return [
            [
                [
                    $config,
                    'badge',
                    'success',
                    null,
                    ['pill'],
                ],
                '<span class="badge text-bg-success rounded-pill"></span>',
            ],
            [
                [
                    $config,
                    'button',
                    'primary',
                    'sm',
                    [],
                ],
                '<a class="btn btn-primary btn-sm" role="button"></a>',
            ],
            [
                [
                    $config,
                    'field.control.text',
                    null,
                    'lg',
                    ['invalid'],
                ],
                "<label class=\"form-label\"></label>\n<input class=\"form-control form-control-lg is-invalid\""
                . ' type="text" aria-invalid="true">',
            ],
            [
                [
                    $config,
                    'alert',
                    'danger',
                    null,
                    ['dismissible'],
                ],
                '',
            ],
            [
                [
                    $config,
                    ComponentName::BADGE,
                    'dark',
                    null,
                    [],
                ],
                '<span class="badge text-bg-dark"></span>',
            ],
        ];
    }

    /**
     * Pairs of recipe names and ordered calls with their arguments, as themes declare them.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function configRecipe(): array
    {
        return [
            [
                [
                    'bench.badge.primary',
                    [
                        [
                            'class',
                            ['badge text-bg-primary'],
                        ],
                    ],
                ],
                [
                    'bench.badge.primary',
                    1,
                    ['class'],
                ],
            ],
            [
                [
                    'bench.alert.warning',
                    [
                        [
                            'class',
                            ['alert alert-warning'],
                        ],
                        [
                            'addAttribute',
                            [
                                'role',
                                'alert',
                            ],
                        ],
                        [
                            'dismissible',
                            [true],
                        ],
                    ],
                ],
                [
                    'bench.alert.warning',
                    3,
                    [
                        'class',
                        'addAttribute',
                        'dismissible',
                    ],
                ],
            ],
            [
                [
                    'bench.button.secondary',
                    [
                        [
                            'class',
                            ['btn btn-secondary'],
                        ],
                        [
                            'role',
                            ['button'],
                        ],
                        [
                            'class',
                            ['btn-sm'],
                        ],
                        [
                            'addAriaAttribute',
                            [
                                'pressed',
                                'true',
                            ],
                        ],
                    ],
                ],
                [
                    'bench.button.secondary',
                    4,
                    [
                        'class',
                        'role',
                        'class',
                        'addAriaAttribute',
                    ],
                ],
            ],
            [
                [
                    'bench.field.control.text',
                    [
                        [
                            'class',
                            ['form-control'],
                        ],
                        [
                            'prefixTag',
                            [Inline::LABEL],
                        ],
                        [
                            'prefixClass',
                            ['form-label'],
                        ],
                    ],
                ],
                [
                    'bench.field.control.text',
                    3,
                    [
                        'class',
                        'prefixTag',
                        'prefixClass',
                    ],
                ],
            ],
            [
                [
                    'bench.navbar',
                    [
                        [
                            'containerTag',
                            [Block::NAV],
                        ],
                        [
                            'containerClass',
                            ['navbar navbar-expand-lg'],
                        ],
                        [
                            'listClass',
                            ['navbar-nav'],
                        ],
                        [
                            'linkClass',
                            ['nav-link'],
                        ],
                        [
                            'linkActiveClass',
                            ['nav-link active'],
                        ],
                    ],
                ],
                [
                    'bench.navbar',
                    5,
                    [
                        'containerTag',
                        'containerClass',
                        'listClass',
                        'linkClass',
                        'linkActiveClass',
                    ],
                ],
            ],
        ];
    }

    /**
     * Copies every non-empty string of a value, in nested arrays too, without making references.
     */
    private static function copyStrings(mixed $value): mixed
    {
        if (is_string($value) && $value !== '') {
            $copy = $value;
            $copy[0] = $value[0];

            return $copy;
        }

        if (is_array($value)) {
            foreach ($value as $key => $item) {
                $value[$key] = self::copyStrings($item);
            }
        }

        return $value;
    }

    /**
     * Creates component contexts and reads back their normalized values.
     *
     * @param list<mixed> $batch Inputs of `config-context` cases.
     *
     * @return list<mixed[]> Component, qualifiers, states, metadata and whether the context is active, for each call.
     */
    private static function createContexts(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /**
             * @var array{
             *     string|BackedEnum,
             *     string|BackedEnum|null,
             *     string|BackedEnum|null,
             *     string|BackedEnum|null,
             *     mixed[],
             *     mixed[],
             * } $item
             */
            [$component, $variant, $size, $scheme, $states, $metadata] = $item;

            $context = new ComponentContext($component, $variant, $size, $scheme, $states, $metadata);

            $results[] = [
                $context->component,
                $context->variant,
                $context->size,
                $context->scheme,
                $context->states,
                $context->metadata,
                $context->hasState(ComponentState::ACTIVE),
            ];
        }

        return $results;
    }

    /**
     * Creates elements through the component factory of the config, which also applies the theme recipes.
     *
     * @param list<mixed> $batch Inputs of `config-create` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    private static function createFromConfigs(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{Config, string|ComponentName, string|null, string|null, list<string>} $item */
            [$config, $component, $variant, $size, $states] = $item;

            $created = $config->create(new ComponentContext($component, $variant, $size, states: $states));

            $results[] = $created instanceof BaseTag ? $created->render() : get_debug_type($created);
        }

        return $results;
    }

    /**
     * Creates recipes from their calls, as themes do on every lookup.
     *
     * @param list<mixed> $batch Inputs of `config-recipe` cases.
     *
     * @return list<array{string, int, list<string>}> Name, number of calls and methods of each recipe.
     */
    private static function createRecipes(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{string, list<array{string, list<mixed>}>} $item */
            [$name, $definitions] = $item;

            $calls = [];

            foreach ($definitions as [$method, $arguments]) {
                $calls[] = new Call($method, ...$arguments);
            }

            $recipe = new Recipe($name, new Cookbook(...$calls));

            $methods = [];

            foreach ($recipe->cookbook as $call) {
                $methods[] = $call->method;
            }

            $results[] = [
                $recipe->name,
                $recipe->cookbook->count(),
                $methods,
            ];
        }

        return $results;
    }

    /**
     * Creates elements through `tag()`, which applies the class-level defaults through the simple factory.
     *
     * @param list<mixed> $batch Inputs of `tag-create` cases.
     *
     * @return list<array{string, mixed[]}> Class and attributes of each element.
     */
    private static function createTags(array $batch): array
    {
        $results = [];

        foreach ($batch as $class) {
            /** @var class-string<A|Alert|Container|Div|FieldInput|Img|Input|InputText|Li|Span> $class */
            $tag = $class::tag();

            $results[] = [
                $tag::class,
                $tag->getAttributes(),
            ];
        }

        return $results;
    }

    /**
     * Creates elements through `tag()` with definition arrays, which the simple factory applies after the class-level
     * defaults, and renders them.
     *
     * @param list<mixed> $batch Inputs of `tag-defaults` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    private static function createTagsWithDefaults(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{class-string<BaseTag>, list<mixed[]>} $item */
            [$class, $definitions] = $item;

            $results[] = $class::tag(...$definitions)->render();
        }

        return $results;
    }

    /**
     * Creates elements with the simple factory and configures them with a definition array, without class-level
     * defaults, and renders them.
     *
     * @param list<mixed> $batch Inputs of `factory-create` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    private static function createWithFactory(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{class-string<BaseTag>, mixed[]} $item */
            [$class, $definition] = $item;

            $results[] = SimpleFactory::configure(SimpleFactory::create($class), $definition)->render();
        }

        return $results;
    }

    /**
     * Returns the operation and the number of repetitions of a case.
     *
     * @throws InvalidArgumentException if the name is unknown.
     *
     * @return array{string, int}
     */
    private static function definition(string $case): array
    {
        return self::CASES[$case] ?? throw new InvalidArgumentException(sprintf('Unknown case "%s".', $case));
    }

    /**
     * Pairs of prebuilt alerts rendered through the custom hooks of {@see Alert}: plain, dismissible and skipped.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function eventsCustomHooks(): array
    {
        $button = '<button class="btn-close" type="button" aria-label="Close"></button>';

        return [
            [
                Alert::tag()
                    ->class('alert alert-success')
                    ->content('Saved.'),
                "<div class=\"alert alert-success\">\nSaved.\n</div>",
            ],
            [
                Alert::tag()
                    ->class('alert alert-danger')
                    ->addAttribute('role', 'alert')
                    ->content('Failed & retried.'),
                "<div class=\"alert alert-danger\" role=\"alert\">\nFailed &amp; retried.\n</div>",
            ],
            [
                Alert::tag()
                    ->class('alert alert-info')
                    ->html('<strong>Note:</strong> read this.')
                    ->dismissible(true),
                "<div class=\"alert alert-info\">\n<strong>Note:</strong> read this.\n{$button}\n</div>",
            ],
            [
                Alert::tag()
                    ->class('alert alert-warning')
                    ->content('Expires soon.')
                    ->dismissible(true),
                "<div class=\"alert alert-warning\">\nExpires soon.\n{$button}\n</div>",
            ],
            [
                Alert::tag()->class('alert alert-light'),
                '',
            ],
        ];
    }

    /**
     * Pairs of prebuilt block elements of the shapes of {@see eventsCustomHooks()}, rendered through the inherited
     * hooks.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function eventsDefaultHooks(): array
    {
        return [
            [
                Div::tag()
                    ->class('alert alert-success')
                    ->content('Saved.'),
                "<div class=\"alert alert-success\">\nSaved.\n</div>",
            ],
            [
                Div::tag()
                    ->class('alert alert-danger')
                    ->addAttribute('role', 'alert')
                    ->content('Failed & retried.'),
                "<div class=\"alert alert-danger\" role=\"alert\">\nFailed &amp; retried.\n</div>",
            ],
            [
                Div::tag()
                    ->class('alert alert-info')
                    ->html('<strong>Note:</strong> read this.'),
                "<div class=\"alert alert-info\">\n<strong>Note:</strong> read this.\n</div>",
            ],
            [
                Div::tag()
                    ->class('alert alert-warning')
                    ->content('Expires soon.'),
                "<div class=\"alert alert-warning\">\nExpires soon.\n</div>",
            ],
            [
                Div::tag()->class('alert alert-light'),
                "<div class=\"alert alert-light\">\n</div>",
            ],
        ];
    }

    /**
     * Pairs of `tag()` calls on the abstract base classes, which cannot be instantiated.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function exceptionAbstractTag(): array
    {
        $message = "Cannot instantiate abstract class '%s' via 'tag()' method.";

        return [
            [
                static fn(): mixed => BaseTag::tag(),
                [
                    LogicException::class,
                    sprintf(
                        $message,
                        BaseTag::class,
                    ),
                ],
            ],
            [
                static fn(): mixed => BaseBlock::tag(),
                [
                    LogicException::class,
                    sprintf(
                        $message,
                        BaseBlock::class,
                    ),
                ],
            ],
            [
                static fn(): mixed => BaseInline::tag(),
                [
                    LogicException::class,
                    sprintf(
                        $message,
                        BaseInline::class,
                    ),
                ],
            ],
            [
                static fn(): mixed => BaseInput::tag(['class' => 'form-control']),
                [
                    LogicException::class,
                    sprintf(
                        $message,
                        BaseInput::class,
                    ),
                ],
            ],
            [
                static fn(): mixed => BaseVoid::tag(),
                [
                    LogicException::class,
                    sprintf(
                        $message,
                        BaseVoid::class,
                    ),
                ],
            ],
        ];
    }

    /**
     * Pairs of begin/end calls that throw: an `end()` without `begin()` and an `end()` of another class, which then
     * closes the open element so that the stack stays empty.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function exceptionBeginEnd(): array
    {
        $unexpected = "Unexpected '%s::end()' call, a matching 'begin()' is not found.";
        $mismatched = "Mismatched '%s::end()' call, got '%s'.";

        return [
            [
                Div::end(...),
                [
                    LogicException::class,
                    sprintf(
                        $unexpected,
                        Div::class,
                    ),
                ],
            ],
            [
                Ul::end(...),
                [
                    LogicException::class,
                    sprintf(
                        $unexpected,
                        Ul::class,
                    ),
                ],
            ],
            [
                static function (): string {
                    Div::tag()->begin();

                    try {
                        return Ul::end();
                    } finally {
                        Div::end();
                    }
                },
                [
                    RuntimeException::class,
                    sprintf(
                        $mismatched,
                        Div::class,
                        Ul::class,
                    ),
                ],
            ],
            [
                static function (): string {
                    Li::tag()
                        ->class('item')
                        ->begin();

                    try {
                        return Div::end();
                    } finally {
                        Li::end();
                    }
                },
                [
                    RuntimeException::class,
                    sprintf(
                        $mismatched,
                        Li::class,
                        Div::class,
                    ),
                ],
            ],
            [
                Alert::end(...),
                [
                    LogicException::class,
                    sprintf(
                        $unexpected,
                        Alert::class,
                    ),
                ],
            ],
        ];
    }

    /**
     * Pairs of creation and configuration calls that throw: invalid definition keys, an abstract class, a config
     * without factory, a strict recipe call that the element does not have, and invalid names.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function exceptionConfig(): array
    {
        $strict = self::config(true);

        $withoutFactory = new Config(new Theme());

        return [
            [
                static fn(): mixed => Div::tag(['colour' => 'red']),
                [
                    ConfigException::class,
                    sprintf(
                        'Config key "%s::colour" must match a method or property.',
                        Div::class,
                    ),
                ],
            ],
            [
                static fn(): mixed => Div::tag(['card']),
                [
                    ConfigException::class,
                    sprintf(
                        'Config key "%s::0" must be a string naming a method or property.',
                        Div::class,
                    ),
                ],
            ],
            [
                static fn(): mixed => Span::tag(['render' => []]),
                [
                    ConfigException::class,
                    sprintf(
                        'Config method "%s::render()" must return an instance of the tag class; string returned.',
                        Span::class,
                    ),
                ],
            ],
            [
                static fn(): mixed => Div::tag(['getTag' => []]),
                [
                    ConfigException::class,
                    sprintf(
                        'Config method "%s::getTag()" must be a public instance method.',
                        Div::class,
                    ),
                ],
            ],
            [
                static fn(): mixed => SimpleFactory::create(BaseBlock::class),
                [
                    LogicException::class,
                    sprintf(
                        "Cannot instantiate abstract class '%s' via 'tag()' method.",
                        BaseBlock::class,
                    ),
                ],
            ],
            [
                static fn(): mixed => $withoutFactory->create(new ComponentContext('badge')),
                [
                    LogicException::class,
                    'Config does not define a component factory.',
                ],
            ],
            [
                static fn(): mixed => Span::tag()->config($strict, new ComponentContext('notice')),
                [
                    ConfigException::class,
                    sprintf(
                        "Config call 'dismissible' from recipe 'bench.notice' is not a public instance method for"
                        . " component 'notice' (%s).",
                        Span::class,
                    ),
                ],
            ],
            [
                static fn(): mixed => new ComponentContext('field control'),
                [
                    InvalidArgumentException::class,
                    'Component identifier must be non-empty and contain no whitespace.',
                ],
            ],
            [
                static fn(): mixed => new Call('add class'),
                [
                    InvalidArgumentException::class,
                    'Config method must be a non-empty string without whitespace.',
                ],
            ],
            [
                static fn(): mixed => new Recipe('', new Cookbook()),
                [
                    InvalidArgumentException::class,
                    'Recipe name must be non-empty and contain no whitespace.',
                ],
            ],
        ];
    }

    /**
     * Pairs of classes and definition arrays applied by the simple factory to an element without class-level defaults.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function factoryCreate(): array
    {
        return [
            [
                [
                    Div::class,
                    [
                        'class' => 'row g-3',
                        'content' => ['Row'],
                    ],
                ],
                "<div class=\"row g-3\">\nRow\n</div>",
            ],
            [
                [
                    Li::class,
                    [
                        'class' => 'list-group-item',
                        'content' => ['First'],
                    ],
                ],
                "<li class=\"list-group-item\">\nFirst\n</li>",
            ],
            [
                [
                    Label::class,
                    [
                        'for' => ['email'],
                        'class' => 'form-label',
                        'content' => ['Email'],
                    ],
                ],
                '<label class="form-label" for="email">Email</label>',
            ],
            [
                [
                    Input::class,
                    [
                        'type' => ['checkbox'],
                        'name' => ['remember'],
                        'value' => ['1'],
                        'id' => ['remember'],
                    ],
                ],
                '<input id="remember" name="remember" type="checkbox" value="1">',
            ],
            [
                [
                    Hr::class,
                    ['class' => 'my-4'],
                ],
                '<hr class="my-4">',
            ],
            [
                [
                    P::class,
                    [
                        'class' => 'text-muted',
                        'content' => ['No results.'],
                    ],
                ],
                "<p class=\"text-muted\">\nNo results.\n</p>",
            ],
        ];
    }

    /**
     * Pairs of block, list, table and form tags with attributes and content, rendered by `Html::begin()` and
     * `Html::end()`, including the `pre` and `textarea` tags without presentation newlines.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function htmlBeginEnd(): array
    {
        return [
            [
                [
                    Block::DIV,
                    ['class' => 'container'],
                    'Content',
                ],
                "<div class=\"container\">\nContent\n</div>",
            ],
            [
                [
                    Block::SECTION,
                    [
                        'id' => 'features',
                        'class' => 'py-5',
                    ],
                    '<h2>Features</h2>',
                ],
                "<section class=\"py-5\" id=\"features\">\n<h2>Features</h2>\n</section>",
            ],
            [
                [
                    Lists::UL,
                    ['class' => 'list-unstyled'],
                    '<li>One</li>',
                ],
                "<ul class=\"list-unstyled\">\n<li>One</li>\n</ul>",
            ],
            [
                [
                    Block::NAV,
                    ['aria-label' => 'Main'],
                    '<a href="/">Home</a>',
                ],
                "<nav aria-label=\"Main\">\n<a href=\"/\">Home</a>\n</nav>",
            ],
            [
                [
                    Block::PRE,
                    ['class' => 'code'],
                    'echo 1;',
                ],
                '<pre class="code">echo 1;</pre>',
            ],
            [
                [
                    Block::TEXT_AREA,
                    [
                        'name' => 'body',
                        'rows' => 3,
                    ],
                    'Text',
                ],
                '<textarea name="body" rows="3">Text</textarea>',
            ],
            [
                [
                    TableTag::TABLE,
                    ['class' => 'table table-sm'],
                    '<tr><td>1</td></tr>',
                ],
                "<table class=\"table table-sm\">\n<tr><td>1</td></tr>\n</table>",
            ],
            [
                [
                    Block::FORM,
                    [
                        'action' => '/login',
                        'method' => 'post',
                    ],
                    '<input name="user">',
                ],
                "<form action=\"/login\" method=\"post\">\n<input name=\"user\">\n</form>",
            ],
        ];
    }

    /**
     * Pairs of complete block elements rendered by `Html::element()`: plain, encoded and empty content, and the `pre`
     * and `textarea` tags with and without a leading line break.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function htmlElement(): array
    {
        return [
            [
                [
                    Block::DIV,
                    'Content',
                    ['class' => 'card-body'],
                    false,
                ],
                "<div class=\"card-body\">\nContent\n</div>",
            ],
            [
                [
                    Block::P,
                    'Fish & Chips <b>',
                    ['class' => 'lead'],
                    true,
                ],
                "<p class=\"lead\">\nFish &amp; Chips &lt;b&gt;\n</p>",
            ],
            [
                [
                    Block::H2,
                    'Title',
                    ['id' => 'title'],
                    false,
                ],
                "<h2 id=\"title\">\nTitle\n</h2>",
            ],
            [
                [
                    Block::DIV,
                    '',
                    ['class' => 'spacer'],
                    false,
                ],
                "<div class=\"spacer\">\n</div>",
            ],
            [
                [
                    Block::PRE,
                    "\nline",
                    ['class' => 'code'],
                    false,
                ],
                "<pre class=\"code\">\n\nline</pre>",
            ],
            [
                [
                    Block::TEXT_AREA,
                    "\r\nline",
                    ['name' => 'notes'],
                    false,
                ],
                "<textarea name=\"notes\">\n\r\nline</textarea>",
            ],
            [
                [
                    Block::PRE,
                    'plain',
                    [],
                    true,
                ],
                '<pre>plain</pre>',
            ],
            [
                [
                    Lists::LI,
                    'Item',
                    [
                        'class' => 'list-group-item',
                        'data' => ['id' => 3],
                    ],
                    false,
                ],
                "<li class=\"list-group-item\" data-id=\"3\">\nItem\n</li>",
            ],
        ];
    }

    /**
     * Pairs of inline elements rendered by `Html::inline()`, with plain, encoded and multibyte content.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function htmlInline(): array
    {
        return [
            [
                [
                    Inline::A,
                    'Home',
                    [
                        'href' => '/',
                        'class' => 'nav-link active',
                    ],
                    false,
                ],
                '<a class="nav-link active" href="/">Home</a>',
            ],
            [
                [
                    Inline::SPAN,
                    '3',
                    ['class' => 'badge'],
                    false,
                ],
                '<span class="badge">3</span>',
            ],
            [
                [
                    Inline::STRONG,
                    'Tom & Jerry',
                    [],
                    true,
                ],
                '<strong>Tom &amp; Jerry</strong>',
            ],
            [
                [
                    Inline::LABEL,
                    'Email',
                    [
                        'for' => 'email',
                        'class' => 'form-label',
                    ],
                    false,
                ],
                '<label class="form-label" for="email">Email</label>',
            ],
            [
                [
                    Inline::CODE,
                    '<?php',
                    [],
                    true,
                ],
                '<code>&lt;?php</code>',
            ],
            [
                [
                    Inline::BUTTON,
                    'Save',
                    [
                        'type' => 'submit',
                        'class' => 'btn btn-primary',
                        'disabled' => true,
                    ],
                    false,
                ],
                '<button class="btn btn-primary" type="submit" disabled>Save</button>',
            ],
            [
                [
                    Inline::SMALL,
                    'Café',
                    ['class' => 'text-muted'],
                    true,
                ],
                '<small class="text-muted">Café</small>',
            ],
            [
                [
                    Inline::TIME,
                    '10 December',
                    ['datetime' => '2026-12-10'],
                    false,
                ],
                '<time datetime="2026-12-10">10 December</time>',
            ],
        ];
    }

    /**
     * Pairs of void and metadata elements rendered by `Html::void()`, with numeric, boolean, encoded, `class` array
     * and `data` array attributes.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function htmlVoid(): array
    {
        return [
            [
                [
                    Voids::IMG,
                    [
                        'src' => '/logo.svg',
                        'alt' => 'Logo',
                        'width' => 120,
                        'height' => 40,
                    ],
                ],
                '<img src="/logo.svg" alt="Logo" width="120" height="40">',
            ],
            [
                [
                    Voids::INPUT,
                    [
                        'type' => 'email',
                        'name' => 'email',
                        'id' => 'email',
                        'required' => true,
                    ],
                ],
                '<input id="email" name="email" type="email" required>',
            ],
            [
                [
                    Voids::BR,
                    [],
                ],
                '<br>',
            ],
            [
                [
                    Voids::HR,
                    ['class' => 'my-4'],
                ],
                '<hr class="my-4">',
            ],
            [
                [
                    MetadataVoid::META,
                    [
                        'name' => 'description',
                        'content' => "A page & 'more'",
                    ],
                ],
                '<meta name="description" content="A page &amp; &apos;more&apos;">',
            ],
            [
                [
                    MetadataVoid::LINK,
                    [
                        'rel' => 'stylesheet',
                        'href' => '/app.css',
                    ],
                ],
                '<link href="/app.css" rel="stylesheet">',
            ],
            [
                [
                    Voids::SOURCE,
                    [
                        'src' => '/video.webm',
                        'type' => 'video/webm',
                    ],
                ],
                '<source type="video/webm" src="/video.webm">',
            ],
            [
                [
                    Voids::IMG,
                    [
                        'class' => [
                            'avatar',
                            'rounded',
                        ],
                        'data' => ['user' => 42],
                    ],
                ],
                '<img class="avatar rounded" data-user="42">',
            ],
        ];
    }

    /**
     * Pairs of product cards composed of 15 elements four levels deep, each child rendered into its parent.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function nestedChildren(): array
    {
        $pairs = [];

        for ($index = 1; $index <= 4; ++$index) {
            $pairs[] = [
                [
                    "card-{$index}",
                    "/media/product-{$index}.webp",
                    "Product {$index} & Sons",
                    "{$index}0% off",
                    "Hand-made in batch {$index}, ships in 2 days.",
                    [
                        [
                            "/products/{$index}/specs",
                            'Specifications',
                        ],
                        [
                            "/products/{$index}/reviews",
                            'Reviews <new>',
                        ],
                        [
                            "/products/{$index}/faq",
                            'Questions',
                        ],
                    ],
                    "/cart/add/{$index}",
                    'Add to cart',
                ],
                "<div class=\"card\" id=\"card-{$index}\">\n"
                . "<img class=\"card-img-top\" src=\"/media/product-{$index}.webp\" alt=\"Product {$index} &amp; Sons\">\n"
                . "<div class=\"card-body\">\n"
                . "<p class=\"card-title\">\nProduct {$index} &amp; Sons"
                . " <span class=\"badge text-bg-secondary\">{$index}0% off</span>\n</p>\n"
                . "<p class=\"card-text\">\nHand-made in batch {$index}, ships in 2 days.\n</p>\n"
                . "</div>\n"
                . "<ul class=\"list-group list-group-flush\">\n"
                . "<li class=\"list-group-item\">\n<a href=\"/products/{$index}/specs\">Specifications</a>\n</li>\n"
                . "<li class=\"list-group-item\">\n<a href=\"/products/{$index}/reviews\">Reviews &lt;new&gt;</a>\n</li>\n"
                . "<li class=\"list-group-item\">\n<a href=\"/products/{$index}/faq\">Questions</a>\n</li>\n"
                . "</ul>\n"
                . "<div class=\"card-footer\">\n<a class=\"btn btn-primary\" href=\"/cart/add/{$index}\">Add to cart</a>\n"
                . "</div>\n"
                . '</div>',
            ];
        }

        return $pairs;
    }

    /**
     * Pairs of 100 prebuilt block elements opened with `begin()` inside each other and closed with `end()`.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function nestingDeepBeginEnd(): array
    {
        $levels = [];
        $opening = '';
        $closing = '';

        for ($depth = 1; $depth <= 100; ++$depth) {
            $levels[] = Div::tag()->class("depth-{$depth}");

            $opening .= "<div class=\"depth-{$depth}\">\n";
            $closing .= "\n</div>";
        }

        return [
            [
                [$levels, 'Leaf'],
                "{$opening}Leaf{$closing}",
            ],
        ];
    }

    /**
     * Pairs of 100 class names, each the class of a block element that wraps the HTML rendered by the previous one.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function nestingDeepContent(): array
    {
        $classes = [];
        $html = 'Leaf';

        for ($depth = 1; $depth <= 100; ++$depth) {
            $classes[] = "level-{$depth}";
            $html = "<div class=\"level-{$depth}\">\n{$html}\n</div>";
        }

        return [
            [
                [
                    $classes,
                    'Leaf',
                ],
                $html,
            ],
        ];
    }

    /**
     * Pairs of the 100 blocks of a page of 1,000 elements: navigation lists, cards, forms, tables and alerts with
     * badges and buttons configured by the theme, 10 elements each.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function page(): array
    {
        $config = self::config(true);
        $pairs = [];

        for ($block = 0; $block < 100; ++$block) {
            $pairs[] = match ($block % 5) {
                0 => self::pageNav($block),
                1 => self::pageCard($block),
                2 => self::pageForm($block),
                3 => self::pageTable($block),
                default => self::pageAlerts($block, $config),
            };
        }

        return $pairs;
    }

    /**
     * Pair of a page block with a dismissible alert, four badges and two buttons configured by the theme, a paragraph
     * and a rule.
     *
     * @param int $block Index of the block in the page.
     * @param Config $config Config of the theme.
     *
     * @return array{mixed, mixed}
     */
    private static function pageAlerts(int $block, Config $config): array
    {
        $variant = match (intdiv($block, 5) % 4) {
            0 => 'primary',
            1 => 'success',
            2 => 'warning',
            default => 'danger',
        };

        return [
            [
                'alerts',
                [
                    'config' => $config,
                    'variant' => $variant,
                    'message' => "Batch {$block} finished with 3 warnings.",
                    'badges' => [
                        [
                            'primary',
                            'New',
                        ],
                        [
                            'info',
                            "{$block}",
                        ],
                        [
                            'light',
                            'Draft',
                        ],
                        [
                            'dark',
                            'v2',
                        ],
                    ],
                    'buttons' => [
                        [
                            'outline-primary',
                            "/batches/{$block}",
                            'Open',
                        ],
                        [
                            'outline-danger',
                            "/batches/{$block}/delete",
                            'Delete',
                        ],
                    ],
                    'note' => "Batch {$block} log & details.",
                ],
            ],
            "<div class=\"alert alert-{$variant} alert-dismissible\" role=\"alert\">\n"
            . "Batch {$block} finished with 3 warnings.\n"
            . "<button class=\"btn-close\" type=\"button\" aria-label=\"Close\"></button>\n</div>\n"
            . "<div class=\"d-flex gap-2\">\n"
            . "<span class=\"badge text-bg-primary\">New</span>\n"
            . "<span class=\"badge text-bg-info\">{$block}</span>\n"
            . "<span class=\"badge text-bg-light\">Draft</span>\n"
            . "<span class=\"badge text-bg-dark\">v2</span>\n"
            . "<a class=\"btn btn-outline-primary btn-sm\" href=\"/batches/{$block}\" role=\"button\">Open</a>\n"
            . "<a class=\"btn btn-outline-danger btn-sm\" href=\"/batches/{$block}/delete\" role=\"button\">Delete</a>\n"
            . "</div>\n"
            . "<p class=\"small\">\nBatch {$block} log &amp; details.\n</p>\n"
            . '<hr>',
        ];
    }

    /**
     * Pair of a page block with a product card inside a container: image, title with a badge, text, link and footer.
     *
     * @param int $block Index of the block in the page.
     *
     * @return array{mixed, mixed}
     */
    private static function pageCard(int $block): array
    {
        return [
            [
                'card',
                [
                    'id' => "card-{$block}",
                    'image' => "/media/card-{$block}.webp",
                    'title' => "Product {$block}",
                    'badge' => "#{$block}",
                    'text' => "Hand-made item {$block} & free shipping.",
                    'href' => "/products/{$block}",
                    'footer' => "Updated {$block} minutes ago",
                ],
            ],
            "<div class=\"container\">\n<div class=\"card h-100\" id=\"card-{$block}\">\n"
            . "<img class=\"card-img-top\" src=\"/media/card-{$block}.webp\" alt=\"Product {$block}\" width=\"320\""
            . " height=\"180\">\n"
            . "<div class=\"card-body\">\n"
            . "<p class=\"card-title\">\nProduct {$block} <span class=\"badge text-bg-secondary\">#{$block}</span>\n</p>\n"
            . "<p class=\"card-text\">\nHand-made item {$block} &amp; free shipping.\n</p>\n"
            . "<a class=\"btn btn-primary\" href=\"/products/{$block}\">View</a>\n"
            . "</div>\n"
            . "<div class=\"card-footer\">\n<span class=\"text-body-secondary\">Updated {$block} minutes ago</span>\n"
            . "</div>\n"
            . "</div>\n</div>",
        ];
    }

    /**
     * Pair of a page block with a form row: two fields with label, hint and error, a checkbox with its label and a
     * submit button.
     *
     * @param int $block Index of the block in the page.
     *
     * @return array{mixed, mixed}
     */
    private static function pageForm(int $block): array
    {
        $error = $block % 2 === 0 ? '' : 'Name is required.';
        $errorHtml = $error === '' ? '' : "\n<span class=\"invalid-feedback\">{$error}</span>";

        return [
            [
                'form',
                [
                    'id' => "form-{$block}",
                    'email' => "email-{$block}",
                    'emailName' => "Contact{$block}[email]",
                    'hint' => "We reply within {$block} hours.",
                    'name' => "name-{$block}",
                    'nameName' => "Contact{$block}[name]",
                    'error' => $error,
                    'remember' => "remember-{$block}",
                    'rememberName' => "Contact{$block}[remember]",
                ],
            ],
            "<div class=\"row g-3\" id=\"form-{$block}\">\n"
            . "<div class=\"col-md-6\">\n<label for=\"email-{$block}\">Email</label>\n"
            . "<input class=\"form-control\" id=\"email-{$block}\" name=\"Contact{$block}[email]\" type=\"email\">\n"
            . "<small class=\"form-text\">We reply within {$block} hours.</small>\n</div>\n"
            . "<div class=\"col-md-6\">\n<label for=\"name-{$block}\">Name</label>\n"
            . "<input class=\"form-control\" id=\"name-{$block}\" name=\"Contact{$block}[name]\" type=\"text\">"
            . "{$errorHtml}\n</div>\n"
            . "<div class=\"col-12 form-check\">\n"
            . "<input class=\"form-check-input\" id=\"remember-{$block}\" name=\"Contact{$block}[remember]\""
            . " type=\"checkbox\" value=\"1\">\n"
            . "<label class=\"form-check-label\" for=\"remember-{$block}\">Remember me</label>\n</div>\n"
            . "<div class=\"col-12\">\n<input class=\"btn btn-primary\" type=\"submit\" value=\"Send\">\n</div>\n"
            . '</div>',
        ];
    }

    /**
     * Pair of a page block with a navigation list of four links and a rule.
     *
     * @param int $block Index of the block in the page.
     *
     * @return array{mixed, mixed}
     */
    private static function pageNav(int $block): array
    {
        return [
            [
                'nav',
                [
                    'id' => "nav-{$block}",
                    'links' => [
                        [
                            "/section-{$block}/overview",
                            "Overview {$block}",
                            true,
                        ],
                        [
                            "/section-{$block}/details",
                            'Details',
                            false,
                        ],
                        [
                            "/section-{$block}/reviews",
                            'Reviews & ratings',
                            false,
                        ],
                        [
                            "/section-{$block}/faq",
                            'FAQ',
                            false,
                        ],
                    ],
                ],
            ],
            "<ul class=\"nav nav-pills\" id=\"nav-{$block}\">\n"
            . "<li class=\"nav-item\">\n<a class=\"nav-link active\" href=\"/section-{$block}/overview\">"
            . "Overview {$block}</a>\n</li>\n"
            . "<li class=\"nav-item\">\n<a class=\"nav-link\" href=\"/section-{$block}/details\">Details</a>\n</li>\n"
            . "<li class=\"nav-item\">\n<a class=\"nav-link\" href=\"/section-{$block}/reviews\">Reviews &amp; ratings</a>"
            . "\n</li>\n"
            . "<li class=\"nav-item\">\n<a class=\"nav-link\" href=\"/section-{$block}/faq\">FAQ</a>\n</li>\n"
            . "</ul>\n<hr class=\"my-2\">",
        ];
    }

    /**
     * Pair of a page block with a table of three rows of two cells.
     *
     * @param int $block Index of the block in the page.
     *
     * @return array{mixed, mixed}
     */
    private static function pageTable(int $block): array
    {
        return [
            [
                'table',
                [
                    'id' => "table-{$block}",
                    'rows' => [
                        [
                            'SKU',
                            "P-{$block}",
                        ],
                        [
                            'Price',
                            "{$block}.99 EUR",
                        ],
                        [
                            'Stock',
                            "{$block} units",
                        ],
                    ],
                ],
            ],
            "<table class=\"table table-sm\" id=\"table-{$block}\">\n"
            . "<tr>\n<td>\nSKU\n</td>\n<td class=\"text-end\">\nP-{$block}\n</td>\n</tr>\n"
            . "<tr>\n<td>\nPrice\n</td>\n<td class=\"text-end\">\n{$block}.99 EUR\n</td>\n</tr>\n"
            . "<tr>\n<td>\nStock\n</td>\n<td class=\"text-end\">\n{$block} units\n</td>\n</tr>\n"
            . '</table>',
        ];
    }

    /**
     * Returns the input and expected output pairs of a case.
     *
     * @throws InvalidArgumentException if the name is unknown.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function pairs(string $case): array
    {
        return match ($case) {
            'begin-end' => self::beginEnd(),
            'begin-end-nested' => self::beginEndNested(),
            'chain-attributes' => self::chainAttributes(),
            'chain-block' => self::chainBlock(),
            'chain-global-attributes' => self::chainGlobalAttributes(),
            'chain-inline' => self::chainInline(),
            'chain-input' => self::chainInput(),
            'chain-void' => self::chainVoid(),
            'config-apply' => self::configApply(),
            'config-apply-non-strict' => self::configApplyNonStrict(),
            'config-context' => self::configContext(),
            'config-create' => self::configCreate(),
            'config-recipe' => self::configRecipe(),
            'events-custom-hooks' => self::eventsCustomHooks(),
            'events-default-hooks' => self::eventsDefaultHooks(),
            'exception-abstract-tag' => self::exceptionAbstractTag(),
            'exception-begin-end' => self::exceptionBeginEnd(),
            'exception-config' => self::exceptionConfig(),
            'factory-create' => self::factoryCreate(),
            'html-begin-end' => self::htmlBeginEnd(),
            'html-element' => self::htmlElement(),
            'html-inline' => self::htmlInline(),
            'html-void' => self::htmlVoid(),
            'nested-children' => self::nestedChildren(),
            'nesting-deep-begin-end' => self::nestingDeepBeginEnd(),
            'nesting-deep-content' => self::nestingDeepContent(),
            'page' => self::page(),
            'render-block' => self::renderBlock(),
            'render-block-inside-begin' => self::renderBlockInsideBegin(),
            'render-block-plain' => self::renderBlockPlain(),
            'render-inline' => self::renderInline(),
            'render-input' => self::renderInput(),
            'render-void' => self::renderVoid(),
            'tag-create' => self::tagCreate(),
            'tag-defaults' => self::tagDefaults(),
            'template-custom' => self::templateCustom(),
            'template-default-token-values' => self::templateDefaultTokenValues(),
            'template-prefix-suffix' => self::templatePrefixSuffix(),
            'template-token-values' => self::templateTokenValues(),
            'template-variations' => self::templateVariations(),
            default => throw new InvalidArgumentException(sprintf('Unknown case "%s".', $case)),
        };
    }

    /**
     * Opens block elements with `begin()`, appends their content and closes them with `end()`.
     *
     * @param list<mixed> $batch Inputs of `begin-end` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    private static function renderBeginEnd(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{BaseBlock, string} $item */
            [$element, $content] = $item;

            $results[] = $element->begin() . $content . $element::end();
        }

        return $results;
    }

    /**
     * Pairs of prebuilt block, list and table elements with attributes and content, plain, encoded and raw.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function renderBlock(): array
    {
        return [
            [
                Div::tag()
                    ->class('container')
                    ->content('Plain text'),
                "<div class=\"container\">\nPlain text\n</div>",
            ],
            [
                P::tag()
                    ->class('lead')
                    ->content('Fish & chips'),
                "<p class=\"lead\">\nFish &amp; chips\n</p>",
            ],
            [
                Ul::tag()
                    ->class('list-unstyled')
                    ->html("<li>One</li>\n<li>Two</li>"),
                "<ul class=\"list-unstyled\">\n<li>One</li>\n<li>Two</li>\n</ul>",
            ],
            [
                Li::tag()
                    ->class('list-group-item active')
                    ->addAriaAttribute('current', 'true')
                    ->content('Active'),
                "<li class=\"list-group-item active\" aria-current=\"true\">\nActive\n</li>",
            ],
            [
                Td::tag()
                    ->addAttribute('colspan', 2)
                    ->content('Total'),
                "<td colspan=\"2\">\nTotal\n</td>",
            ],
            [
                Container::tag()
                    ->id('page')
                    ->html('<main>Page</main>'),
                "<div class=\"container\" id=\"page\">\n<main>Page</main>\n</div>",
            ],
            [
                Div::tag(),
                "<div>\n</div>",
            ],
            [
                Div::tag()
                    ->class('card')
                    ->dataAttributes(['id' => 8, 'type' => 'product'])
                    ->ariaAttributes(['label' => 'Product 8'])
                    ->html('<h3>Product 8</h3>'),
                "<div class=\"card\" data-id=\"8\" data-type=\"product\" aria-label=\"Product 8\">\n<h3>Product 8</h3>\n"
                . '</div>',
            ],
        ];
    }

    /**
     * Pairs of a prebuilt block element opened with `begin()` and the prebuilt block elements rendered before its
     * `end()`, each of which checks the open elements to know whether it is one of them.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function renderBlockInsideBegin(): array
    {
        return [
            [
                [
                    Div::tag()->class('container'),
                    [
                        P::tag()->content('First'),
                        P::tag()->content('Second'),
                        Div::tag()
                            ->class('row')
                            ->content('Row'),
                    ],
                ],
                "<div class=\"container\">\n<p>\nFirst\n</p>\n<p>\nSecond\n</p>\n<div class=\"row\">\nRow\n</div>\n</div>",
            ],
            [
                [
                    Ul::tag()->class('nav'),
                    [
                        Li::tag()->content('Home'),
                        Li::tag()->content('Docs'),
                        Li::tag()->content('Blog'),
                        Li::tag()->content('About'),
                    ],
                ],
                "<ul class=\"nav\">\n<li>\nHome\n</li>\n<li>\nDocs\n</li>\n<li>\nBlog\n</li>\n<li>\nAbout\n</li>\n</ul>",
            ],
            [
                [
                    Table::tag()->class('table'),
                    [
                        Tr::tag()->html('<td>1</td>'),
                        Tr::tag()->html('<td>2</td>'),
                        Tr::tag()->html('<td>3</td>'),
                    ],
                ],
                "<table class=\"table\">\n<tr>\n<td>1</td>\n</tr>\n<tr>\n<td>2</td>\n</tr>\n<tr>\n<td>3</td>\n</tr>\n</table>",
            ],
            [
                [
                    Div::tag()->class('card'),
                    [
                        Div::tag()
                            ->class('card-body')
                            ->content('Body'),
                        Div::tag()
                            ->class('card-footer')
                            ->content('Footer'),
                    ],
                ],
                "<div class=\"card\">\n<div class=\"card-body\">\nBody\n</div>\n<div class=\"card-footer\">\nFooter\n</div>\n"
                . '</div>',
            ],
        ];
    }

    /**
     * Pairs of prebuilt block, list and table elements without attributes: empty, with text and with raw HTML.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function renderBlockPlain(): array
    {
        return [
            [
                Div::tag(),
                "<div>\n</div>",
            ],
            [
                Div::tag()->content('Plain text'),
                "<div>\nPlain text\n</div>",
            ],
            [
                P::tag()->content('Fish & chips'),
                "<p>\nFish &amp; chips\n</p>",
            ],
            [
                Ul::tag()->html("<li>One</li>\n<li>Two</li>"),
                "<ul>\n<li>One</li>\n<li>Two</li>\n</ul>",
            ],
            [
                Li::tag()->content('Item'),
                "<li>\nItem\n</li>",
            ],
            [
                Table::tag()->html('<tr><td>1</td></tr>'),
                "<table>\n<tr><td>1</td></tr>\n</table>",
            ],
            [
                Tr::tag()->html('<td>1</td>'),
                "<tr>\n<td>1</td>\n</tr>",
            ],
            [
                Td::tag()->content('Total'),
                "<td>\nTotal\n</td>",
            ],
        ];
    }

    /**
     * Composes product cards of 15 elements, rendering each child into its parent.
     *
     * @param list<mixed> $batch Inputs of `nested-children` cases.
     *
     * @return list<string> Rendered card of each call.
     */
    private static function renderCards(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{string, string, string, string, string, list<array{string, string}>, string, string} $item */
            [$id, $image, $title, $badge, $text, $links, $footerHref, $footerLabel] = $item;

            $listItems = [];

            foreach ($links as [$href, $label]) {
                $listItems[] = Li::tag()
                    ->class('list-group-item')
                    ->html(A::tag()->href($href)->content($label)->render())
                    ->render();
            }

            $results[] = Div::tag()
                ->id($id)
                ->class('card')
                ->html(
                    Img::tag()
                        ->class('card-img-top')
                        ->src($image)
                        ->alt($title)
                        ->render(),
                    "\n",
                    Div::tag()
                        ->class('card-body')
                        ->html(
                            P::tag()
                                ->class('card-title')
                                ->content($title, ' ')
                                ->html(
                                    Span::tag()
                                        ->class('badge text-bg-secondary')
                                        ->content($badge)
                                        ->render(),
                                )
                                ->render(),
                            "\n",
                            P::tag()
                                ->class('card-text')
                                ->content($text)
                                ->render(),
                        )
                        ->render(),
                    "\n",
                    Ul::tag()
                        ->class('list-group list-group-flush')
                        ->html(implode("\n", $listItems))
                        ->render(),
                    "\n",
                    Div::tag()
                        ->class('card-footer')
                        ->html(
                            A::tag()
                                ->href($footerHref)
                                ->class('btn btn-primary')
                                ->content($footerLabel)
                                ->render(),
                        )
                        ->render(),
                )
                ->render();
        }

        return $results;
    }

    /**
     * Renders prebuilt elements.
     *
     * @param list<mixed> $batch Inputs of `render` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    private static function renderElements(array $batch): array
    {
        $results = [];

        foreach ($batch as $element) {
            /** @var BaseTag $element */
            $results[] = $element->render();
        }

        return $results;
    }

    /**
     * Renders block elements with `Html::begin()`, their content and `Html::end()`.
     *
     * @param list<mixed> $batch Inputs of `html-begin-end` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    private static function renderHtmlBeginEnd(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{BackedEnum, mixed[], string} $item */
            [$tag, $attributes, $content] = $item;

            $results[] = Html::begin($tag, $attributes) . $content . Html::end($tag);
        }

        return $results;
    }

    /**
     * Renders complete block elements with `Html::element()`.
     *
     * @param list<mixed> $batch Inputs of `html-element` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    private static function renderHtmlElements(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{BackedEnum, string, mixed[], bool} $item */
            [$tag, $content, $attributes, $encode] = $item;

            $results[] = Html::element($tag, $content, $attributes, $encode);
        }

        return $results;
    }

    /**
     * Renders inline elements with `Html::inline()`.
     *
     * @param list<mixed> $batch Inputs of `html-inline` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    private static function renderHtmlInline(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{BackedEnum, string, mixed[], bool} $item */
            [$tag, $content, $attributes, $encode] = $item;

            $results[] = Html::inline($tag, $content, $attributes, $encode);
        }

        return $results;
    }

    /**
     * Renders void elements with `Html::void()`.
     *
     * @param list<mixed> $batch Inputs of `html-void` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    private static function renderHtmlVoid(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{BackedEnum, mixed[]} $item */
            [$tag, $attributes] = $item;

            $results[] = Html::void($tag, $attributes);
        }

        return $results;
    }

    /**
     * Pairs of prebuilt inline elements whose prefix and suffix take every path of the element builder: no tag, an
     * inline tag, a void tag and a block tag.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function renderInline(): array
    {
        return [
            [
                Span::tag()
                    ->class('badge')
                    ->content('New'),
                '<span class="badge">New</span>',
            ],
            [
                Span::tag()
                    ->content('Plain')
                    ->prefix('Before')
                    ->suffix('After'),
                "Before\n<span>Plain</span>\nAfter",
            ],
            [
                A::tag()
                    ->href('/')
                    ->content('Home')
                    ->prefixTag(Inline::I)
                    ->prefixClass('bi bi-house'),
                "<i class=\"bi bi-house\"></i>\n<a href=\"/\">Home</a>",
            ],
            [
                Label::tag()
                    ->for('email')
                    ->content('Email')
                    ->suffix('*')
                    ->suffixTag(Inline::SPAN)
                    ->suffixClass('text-danger'),
                "<label for=\"email\">Email</label>\n<span class=\"text-danger\">*</span>",
            ],
            [
                Span::tag()
                    ->content('Avatar')
                    ->prefixTag(Voids::IMG)
                    ->prefixAttributes(['src' => '/a.png', 'alt' => 'A', 'class' => 'avatar']),
                "<img class=\"avatar\" src=\"/a.png\" alt=\"A\">\n<span>Avatar</span>",
            ],
            [
                Span::tag()
                    ->content('Help')
                    ->suffix('More help')
                    ->suffixTag(Block::DIV)
                    ->suffixClass('form-text'),
                "<span>Help</span>\n<div class=\"form-text\">\nMore help\n</div>",
            ],
            [
                A::tag()
                    ->href('/cart')
                    ->class('btn btn-outline-dark')
                    ->content('Cart')
                    ->prefix('<i class="bi bi-cart"></i>')
                    ->suffix('3')
                    ->suffixTag(Inline::SPAN)
                    ->suffixClass('badge bg-dark')
                    ->template('{prefix} {tag} {suffix}'),
                '<i class="bi bi-cart"></i> <a class="btn btn-outline-dark" href="/cart">Cart</a>'
                . ' <span class="badge bg-dark">3</span>',
            ],
            [
                Span::tag()->content('Ünïcödé text'),
                '<span>Ünïcödé text</span>',
            ],
        ];
    }

    /**
     * Pairs of prebuilt input elements: typed by a setter and by class-level defaults, with label prefix and output
     * suffix, and a form field with extra token values.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function renderInput(): array
    {
        return [
            [
                Input::tag()
                    ->type('checkbox')
                    ->name('remember')
                    ->id('remember')
                    ->value(1),
                '<input id="remember" name="remember" type="checkbox" value="1">',
            ],
            [
                InputText::tag()->id('q')->name('q')->placeholder('Search'),
                '<input id="q" name="q" type="text" placeholder="Search">',
            ],
            [
                InputText::tag()
                    ->id('city')
                    ->name('city')
                    ->value('Lyon')
                    ->prefix('City')
                    ->prefixTag(Inline::LABEL)
                    ->prefixAttributes(['for' => 'city']),
                "<label for=\"city\">City</label>\n<input id=\"city\" name=\"city\" type=\"text\" value=\"Lyon\">",
            ],
            [
                Input::tag()
                    ->type('range')
                    ->name('volume')
                    ->addAttribute('min', 0)
                    ->addAttribute('max', 10)
                    ->suffix('10')
                    ->suffixTag(Inline::OUTPUT),
                "<input name=\"volume\" type=\"range\" min=\"0\" max=\"10\">\n<output>10</output>",
            ],
            [
                Input::tag()
                    ->type('submit')
                    ->value('Save')
                    ->class('btn btn-primary')
                    ->disabled(true),
                '<input class="btn btn-primary" type="submit" value="Save" disabled>',
            ],
            [
                FieldInput::tag()
                    ->id('age')
                    ->name('age')
                    ->type('number')
                    ->label('Age')
                    ->error('Must be 18 or older.'),
                "<label for=\"age\">Age</label>\n<input id=\"age\" name=\"age\" type=\"number\">\n"
                . '<span class="invalid-feedback">Must be 18 or older.</span>',
            ],
        ];
    }

    /**
     * Opens a block element with `begin()`, renders its children, one per line, and closes it with `end()`.
     *
     * @param list<mixed> $batch Inputs of `render-inside-begin` cases.
     *
     * @return list<string> Rendered element of each call.
     */
    private static function renderInsideBegin(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{BaseBlock, list<BaseBlock>} $item */
            [$parent, $children] = $item;

            $html = $parent->begin();
            $rendered = [];

            foreach ($children as $child) {
                $rendered[] = $child->render();
            }

            $results[] = $html . implode("\n", $rendered) . $parent::end();
        }

        return $results;
    }

    /**
     * Opens block elements with `begin()` inside each other, appends the content and closes them with `end()`.
     *
     * @param list<mixed> $batch Inputs of `begin-end-nested` cases.
     *
     * @return list<string> Rendered elements of each call.
     */
    private static function renderNestedBeginEnd(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{list<BaseBlock>, string} $item */
            [$levels, $content] = $item;

            $html = '';

            foreach ($levels as $level) {
                $html .= $level->begin();
            }

            $html .= $content;

            foreach (array_reverse($levels) as $level) {
                $html .= $level::end();
            }

            $results[] = $html;
        }

        return $results;
    }

    /**
     * Wraps the content in block elements, each one rendered into the next.
     *
     * @param list<mixed> $batch Inputs of `nesting-deep-content` cases.
     *
     * @return list<string> Rendered elements of each call.
     */
    private static function renderNestedContent(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{list<string>, string} $item */
            [$classes, $html] = $item;

            foreach ($classes as $class) {
                $html = Div::tag()
                    ->class($class)
                    ->html($html)
                    ->render();
            }

            $results[] = $html;
        }

        return $results;
    }

    /**
     * Renders a page block with a dismissible alert, badges and buttons configured by the theme, a paragraph and a
     * rule.
     *
     * @param array<string, mixed> $data Values of the block.
     *
     * @return string Rendered block.
     */
    private static function renderPageAlerts(array $data): string
    {
        /**
         * @var array{
         *     config: Config,
         *     variant: string,
         *     message: string,
         *     badges: list<array{string, string}>,
         *     buttons: list<array{string, string, string}>,
         *     note: string,
         * } $data
         */
        [
            'config' => $config,
            'variant' => $variant,
            'message' => $message,
            'badges' => $badgeList,
            'buttons' => $buttonList,
            'note' => $note,
        ] = $data;

        $badges = [];

        foreach ($badgeList as [$badgeVariant, $label]) {
            $badges[] = Span::tag()
                ->config($config, new ComponentContext('badge', $badgeVariant))
                ->content($label)
                ->render();
        }

        $buttons = [];

        foreach ($buttonList as [$buttonVariant, $href, $label]) {
            $buttons[] = A::tag()
                ->config($config, new ComponentContext('button', $buttonVariant, 'sm'))
                ->href($href)
                ->content($label)
                ->render();
        }

        return Alert::tag()
            ->config($config, new ComponentContext('alert', $variant, states: ['dismissible']))
            ->content($message)
            ->render()
            . "\n"
            . Div::tag()
                ->class('d-flex gap-2')
                ->html(implode("\n", $badges), "\n", implode("\n", $buttons))
                ->render()
            . "\n"
            . P::tag()
                ->class('small')
                ->content($note)
                ->render()
            . "\n"
            . Hr::tag()->render();
    }

    /**
     * Renders a page block with a product card inside a container.
     *
     * @param array<string, mixed> $data Values of the block.
     *
     * @return string Rendered block.
     */
    private static function renderPageCard(array $data): string
    {
        /**
         * @var array{
         *     id: string,
         *     image: string,
         *     title: string,
         *     badge: string,
         *     text: string,
         *     href: string,
         *     footer: string,
         * } $data
         */
        [
            'id' => $id,
            'image' => $image,
            'title' => $title,
            'badge' => $badge,
            'text' => $text,
            'href' => $href,
            'footer' => $footer,
        ] = $data;

        $card = Div::tag()
            ->id($id)
            ->class('card h-100')
            ->html(
                Img::tag()
                    ->class('card-img-top')
                    ->src($image)
                    ->alt($title)
                    ->width(320)
                    ->height(180)
                    ->render(),
                "\n",
                Div::tag()
                    ->class('card-body')
                    ->html(
                        P::tag()
                            ->class('card-title')
                            ->content($title, ' ')
                            ->html(
                                Span::tag()
                                    ->class('badge text-bg-secondary')
                                    ->content($badge)
                                    ->render(),
                            )
                            ->render(),
                        "\n",
                        P::tag()
                            ->class('card-text')
                            ->content($text)
                            ->render(),
                        "\n",
                        A::tag()
                            ->href($href)
                            ->class('btn btn-primary')
                            ->content('View')
                            ->render(),
                    )
                    ->render(),
                "\n",
                Div::tag()
                    ->class('card-footer')
                    ->html(
                        Span::tag()
                            ->class('text-body-secondary')
                            ->content($footer)
                            ->render(),
                    )
                    ->render(),
            )
            ->render();

        return Container::tag()
            ->html($card)
            ->render();
    }

    /**
     * Renders a page block with a form row of two fields, a checkbox and a submit button.
     *
     * @param array<string, mixed> $data Values of the block.
     *
     * @return string Rendered block.
     */
    private static function renderPageForm(array $data): string
    {
        /**
         * @var array{
         *     id: string,
         *     email: string,
         *     emailName: string,
         *     hint: string,
         *     name: string,
         *     nameName: string,
         *     error: string,
         *     remember: string,
         *     rememberName: string,
         * } $data
         */
        [
            'id' => $id,
            'email' => $email,
            'emailName' => $emailName,
            'hint' => $hint,
            'name' => $name,
            'nameName' => $nameName,
            'error' => $error,
            'remember' => $remember,
            'rememberName' => $rememberName,
        ] = $data;

        return Div::tag()
            ->class('row g-3')
            ->id($id)
            ->html(
                Div::tag()
                    ->class('col-md-6')
                    ->html(
                        FieldInput::tag()
                            ->id($email)
                            ->name($emailName)
                            ->type('email')
                            ->class('form-control')
                            ->label('Email')
                            ->hint($hint)
                            ->render(),
                    )
                    ->render(),
                "\n",
                Div::tag()
                    ->class('col-md-6')
                    ->html(
                        FieldInput::tag()
                            ->id($name)
                            ->name($nameName)
                            ->type('text')
                            ->class('form-control')
                            ->label('Name')
                            ->error($error)
                            ->render(),
                    )
                    ->render(),
                "\n",
                Div::tag()
                    ->class('col-12 form-check')
                    ->html(
                        Input::tag()
                            ->type('checkbox')
                            ->class('form-check-input')
                            ->id($remember)
                            ->name($rememberName)
                            ->value(1)
                            ->render(),
                        "\n",
                        Label::tag()
                            ->class('form-check-label')
                            ->for($remember)
                            ->content('Remember me')
                            ->render(),
                    )
                    ->render(),
                "\n",
                Div::tag()
                    ->class('col-12')
                    ->html(
                        Input::tag()
                            ->type('submit')
                            ->class('btn btn-primary')
                            ->value('Send')
                            ->render(),
                    )
                    ->render(),
            )
            ->render();
    }

    /**
     * Renders a page block with a navigation list of links and a rule.
     *
     * @param array<string, mixed> $data Values of the block.
     *
     * @return string Rendered block.
     */
    private static function renderPageNav(array $data): string
    {
        /** @var array{id: string, links: list<array{string, string, bool}>} $data */
        ['id' => $id, 'links' => $links] = $data;

        $items = [];

        foreach ($links as [$href, $label, $active]) {
            $items[] = Li::tag()
                ->class('nav-item')
                ->html(
                    A::tag()
                        ->href($href)
                        ->class($active ? 'nav-link active' : 'nav-link')
                        ->content($label)->render()
                )
                ->render();
        }

        return Ul::tag()
            ->class('nav nav-pills')
            ->id($id)
            ->html(implode("\n", $items))
            ->render()
            . "\n"
            . Hr::tag()
                ->class('my-2')
                ->render();
    }

    /**
     * Renders the blocks of a page.
     *
     * @param list<mixed> $batch Inputs of `page` cases.
     *
     * @return list<string> Rendered block of each call.
     */
    private static function renderPages(array $batch): array
    {
        $results = [];

        foreach ($batch as $item) {
            /** @var array{string, array<string, mixed>} $item */
            [$shape, $data] = $item;

            $results[] = match ($shape) {
                'alerts' => self::renderPageAlerts($data),
                'card' => self::renderPageCard($data),
                'form' => self::renderPageForm($data),
                'nav' => self::renderPageNav($data),
                default => self::renderPageTable($data),
            };
        }

        return $results;
    }

    /**
     * Renders a page block with a table of rows of two cells.
     *
     * @param array<string, mixed> $data Values of the block.
     *
     * @return string Rendered block.
     */
    private static function renderPageTable(array $data): string
    {
        /** @var array{id: string, rows: list<array{string, string}>} $data */
        ['id' => $id, 'rows' => $rows] = $data;

        $cells = [];

        foreach ($rows as [$name, $value]) {
            $cells[] = Tr::tag()
                ->html(
                    Td::tag()
                        ->content($name)
                        ->render(),
                    "\n",
                    Td::tag()
                            ->class('text-end')
                            ->content($value)
                            ->render(),
                )
                ->render();
        }

        return Table::tag()
            ->class('table table-sm')
            ->id($id)
            ->html(implode("\n", $cells))
            ->render();
    }

    /**
     * Pairs of prebuilt void elements with and without attributes.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function renderVoid(): array
    {
        return [
            [
                Img::tag()
                    ->src('/a.webp')
                    ->alt('A')
                    ->width(64)
                    ->height(64),
                '<img src="/a.webp" alt="A" width="64" height="64">',
            ],
            [
                Hr::tag(),
                '<hr>',
            ],
            [
                Hr::tag()->class('my-4 border-2'),
                '<hr class="my-4 border-2">',
            ],
            [
                Img::tag()
                    ->class('img-fluid')
                    ->src('/b.jpg')
                    ->alt('B & C')
                    ->addAttribute('loading', 'lazy'),
                '<img class="img-fluid" src="/b.jpg" alt="B &amp; C" loading="lazy">',
            ],
            [
                Img::tag()
                    ->src('/c.png')
                    ->alt('')
                    ->dataAttributes(['zoom' => '/c-large.png']),
                '<img src="/c.png" data-zoom="/c-large.png">',
            ],
            [
                Hr::tag()
                    ->role('presentation')
                    ->addAriaAttribute('hidden', 'true'),
                '<hr role="presentation" aria-hidden="true">',
            ],
        ];
    }

    /**
     * Repeats a list.
     *
     * @param list<mixed> $values Values to repeat.
     * @param int $times Number of repetitions.
     *
     * @return list<mixed>
     */
    private static function repeat(array $values, int $times): array
    {
        $repeated = [];

        for ($time = 0; $time < $times; ++$time) {
            foreach ($values as $value) {
                $repeated[] = $value;
            }
        }

        return $repeated;
    }

    /**
     * Pairs of element classes created through `tag()`, with and without class-level defaults, against their class and
     * attributes.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function tagCreate(): array
    {
        return [
            [
                Div::class,
                [
                    Div::class,
                    [],
                ],
            ],
            [
                Span::class,
                [
                    Span::class,
                    [],
                ],
            ],
            [
                A::class,
                [
                    A::class,
                    [],
                ],
            ],
            [
                Input::class,
                [
                    Input::class,
                    [],
                ],
            ],
            [
                InputText::class,
                [
                    InputText::class,
                    ['type' => 'text'],
                ],
            ],
            [
                Img::class,
                [
                    Img::class,
                    [],
                ],
            ],
            [
                Li::class,
                [
                    Li::class,
                    [],
                ],
            ],
            [
                Container::class,
                [
                    Container::class,
                    ['class' => 'container'],
                ],
            ],
            [
                FieldInput::class,
                [
                    FieldInput::class,
                    [],
                ],
            ],
            [
                Alert::class,
                [
                    Alert::class,
                    [],
                ],
            ],
        ];
    }

    /**
     * Pairs of element classes and the definition arrays passed to `tag()`, applied after the class-level defaults:
     * strings, argument lists, several arrays and custom setters.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function tagDefaults(): array
    {
        return [
            [
                [
                    Div::class,
                    [
                        [
                            'class' => 'card',
                            'id' => ['card-1'],
                            'content' => ['Body'],
                        ],
                    ],
                ],
                "<div class=\"card\" id=\"card-1\">\nBody\n</div>",
            ],
            [
                [
                    Container::class,
                    [['class' => 'container-fluid']],
                ],
                "<div class=\"container container-fluid\">\n</div>",
            ],
            [
                [
                    A::class,
                    [
                        [
                            'href' => ['/docs'],
                            'class' => 'nav-link',
                        ],
                        ['content' => ['Docs']],
                    ],
                ],
                '<a class="nav-link" href="/docs">Docs</a>',
            ],
            [
                [
                    InputText::class,
                    [
                        [
                            'id' => ['name'],
                            'name' => ['name'],
                            'placeholder' => ['Your name'],
                            'required' => [true],
                        ],
                    ],
                ],
                '<input id="name" name="name" type="text" placeholder="Your name" required>',
            ],
            [
                [
                    Span::class,
                    [
                        [
                            'class' => 'badge',
                            'content' => ['4'],
                        ],
                        [
                            'addAriaAttribute' => [
                                'label',
                                'Unread',
                            ],
                        ],
                    ],
                ],
                '<span class="badge" aria-label="Unread">4</span>',
            ],
            [
                [
                    Img::class,
                    [
                        [
                            'src' => ['/photo.webp'],
                            'alt' => ['Photo'],
                            'width' => [320],
                            'height' => [180],
                        ],
                    ],
                ],
                '<img src="/photo.webp" alt="Photo" width="320" height="180">',
            ],
            [
                [
                    FieldInput::class,
                    [
                        [
                            'id' => ['email'],
                            'name' => ['email'],
                            'type' => ['email'],
                            'label' => ['Email'],
                            'hint' => ['We never share it.'],
                        ],
                    ],
                ],
                "<label for=\"email\">Email</label>\n<input id=\"email\" name=\"email\" type=\"email\">\n"
                . '<small class="form-text">We never share it.</small>',
            ],
            [
                [
                    Alert::class,
                    [
                        [
                            'class' => 'alert alert-info',
                            'addAttribute' => ['role', 'alert'],
                            'content' => ['Saved.'],
                            'dismissible' => [true],
                        ],
                    ],
                ],
                "<div class=\"alert alert-info\" role=\"alert\">\nSaved.\n"
                . "<button class=\"btn-close\" type=\"button\" aria-label=\"Close\"></button>\n</div>",
            ],
        ];
    }

    /**
     * Pairs of prebuilt inline and input elements with a custom template and no prefix, suffix or extra token values.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function templateCustom(): array
    {
        return [
            [
                Span::tag()
                    ->class('badge')
                    ->content('New')
                    ->template('<li>{tag}</li>'),
                '<li><span class="badge">New</span></li>',
            ],
            [
                A::tag()
                    ->href('/docs')
                    ->content('Docs')
                    ->template('{tag}'),
                '<a href="/docs">Docs</a>',
            ],
            [
                Label::tag()
                    ->for('email')
                    ->content('Email')
                    ->template("<div class=\"mb-3\">\n{tag}\n</div>"),
                "<div class=\"mb-3\">\n<label for=\"email\">Email</label>\n</div>",
            ],
            [
                Span::tag()
                    ->content('Literal')
                    ->template('{prefix}\n{tag}\n{suffix}'),
                '<span>Literal</span>',
            ],
            [
                InputText::tag()
                    ->id('q')
                    ->name('q')
                    ->template('<div class="input-group">{tag}</div>'),
                '<div class="input-group"><input id="q" name="q" type="text"></div>',
            ],
            [
                Input::tag()
                    ->type('checkbox')
                    ->id('remember')
                    ->template("{tag}\n{suffix}"),
                '<input id="remember" type="checkbox">',
            ],
        ];
    }

    /**
     * Pairs of prebuilt form fields with the default input template set explicitly, so that only their extra token
     * values, all of them empty, keep them on the template path.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function templateDefaultTokenValues(): array
    {
        $template = "{prefix}\n{tag}\n{suffix}";

        return [
            [
                FieldInput::tag()
                    ->id('q')
                    ->name('q')
                    ->type('search')
                    ->template($template),
                '<input id="q" name="q" type="search">',
            ],
            [
                FieldInput::tag()
                    ->id('email')
                    ->name('email')
                    ->type('email')
                    ->class('form-control')
                    ->template($template),
                '<input class="form-control" id="email" name="email" type="email">',
            ],
            [
                FieldInput::tag()
                    ->id('age')
                    ->name('age')
                    ->type('number')
                    ->template($template),
                '<input id="age" name="age" type="number">',
            ],
            [
                FieldInput::tag()
                    ->id('remember')
                    ->name('remember')
                    ->type('checkbox')
                    ->template($template),
                '<input id="remember" name="remember" type="checkbox">',
            ],
        ];
    }

    /**
     * Pairs of prebuilt inline and input elements with the default template and a prefix or a suffix, plain or tagged.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function templatePrefixSuffix(): array
    {
        return [
            [
                Span::tag()
                    ->content('Total')
                    ->prefix('Sum:'),
                "Sum:\n<span>Total</span>",
            ],
            [
                Span::tag()
                    ->content('Price')
                    ->suffix('EUR'),
                "<span>Price</span>\nEUR",
            ],
            [
                A::tag()
                    ->href('/settings')
                    ->content('Settings')
                    ->prefixTag(Inline::I)
                    ->prefixClass('bi bi-gear'),
                "<i class=\"bi bi-gear\"></i>\n<a href=\"/settings\">Settings</a>",
            ],
            [
                Label::tag()
                    ->for('name')
                    ->content('Name')
                    ->suffix('*')
                    ->suffixTag(Inline::SPAN)
                    ->suffixClass('required'),
                "<label for=\"name\">Name</label>\n<span class=\"required\">*</span>",
            ],
            [
                InputText::tag()
                    ->id('zip')
                    ->prefix('ZIP')
                    ->prefixTag(Inline::LABEL)
                    ->prefixAttributes(['for' => 'zip']),
                "<label for=\"zip\">ZIP</label>\n<input id=\"zip\" type=\"text\">",
            ],
            [
                Input::tag()
                    ->type('range')
                    ->name('level')
                    ->suffix('5')
                    ->suffixTag(Inline::OUTPUT),
                "<input name=\"level\" type=\"range\">\n<output>5</output>",
            ],
        ];
    }

    /**
     * Pairs of prebuilt form fields whose label, hint and error reach the template as extra token values.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function templateTokenValues(): array
    {
        return [
            [
                FieldInput::tag()
                    ->id('email')
                    ->name('email')
                    ->type('email')
                    ->class('form-control')
                    ->label('Email')
                    ->hint('We never share it.'),
                "<label for=\"email\">Email</label>\n"
                . "<input class=\"form-control\" id=\"email\" name=\"email\" type=\"email\">\n"
                . '<small class="form-text">We never share it.</small>',
            ],
            [
                FieldInput::tag()
                    ->id('password')
                    ->name('password')
                    ->type('password')
                    ->label('Password')
                    ->error('Too short & weak.'),
                "<label for=\"password\">Password</label>\n<input id=\"password\" name=\"password\" type=\"password\">\n"
                . '<span class="invalid-feedback">Too short &amp; weak.</span>',
            ],
            [
                FieldInput::tag()->id('q')->name('q')->type('search'),
                '<input id="q" name="q" type="search">',
            ],
            [
                FieldInput::tag()
                    ->id('amount')
                    ->name('amount')
                    ->type('number')
                    ->label('Amount')
                    ->prefix('$')
                    ->suffix('.00')
                    ->hint('Two decimals.')
                    ->error('Required.'),
                "<label for=\"amount\">Amount</label>\n$<input id=\"amount\" name=\"amount\" type=\"number\">.00\n"
                . "<small class=\"form-text\">Two decimals.</small>\n<span class=\"invalid-feedback\">Required.</span>",
            ],
            [
                FieldInput::tag()
                    ->id('name')
                    ->name('name')
                    ->type('text')
                    ->label('Name')
                    ->template("<div class=\"mb-3\">\n{label}\n{tag}\n{error}\n</div>")
                    ->error('Required.'),
                "<div class=\"mb-3\">\n<label for=\"name\">Name</label>\n<input id=\"name\" name=\"name\" type=\"text\">\n"
                . "<span class=\"invalid-feedback\">Required.</span>\n</div>",
            ],
            [
                FieldInput::tag()
                    ->id('nom')
                    ->name('nom')
                    ->type('text')
                    ->label('Prénom')
                    ->hint('Tel qu’il apparaît.'),
                "<label for=\"nom\">Prénom</label>\n<input id=\"nom\" name=\"nom\" type=\"text\">\n"
                . '<small class="form-text">Tel qu’il apparaît.</small>',
            ],
        ];
    }

    /**
     * Pairs of prebuilt inline and input elements rendered through the default template, custom templates, literal
     * `\n` separators, CRLF line breaks, empty lines and an unknown token.
     *
     * @return list<array{mixed, mixed}>
     */
    private static function templateVariations(): array
    {
        return [
            [
                Span::tag()
                    ->content('Default')
                    ->prefix('P')
                    ->suffix('S'),
                "P\n<span>Default</span>\nS",
            ],
            [
                Span::tag()
                    ->content('Only tag')
                    ->prefix('P')
                    ->suffix('S')
                    ->template('{tag}'),
                '<span>Only tag</span>',
            ],
            [
                Span::tag()
                    ->content('Inline')
                    ->prefix('[')
                    ->suffix(']')
                    ->template('{prefix}{tag}{suffix}'),
                '[<span>Inline</span>]',
            ],
            [
                InputText::tag()
                    ->id('amount')
                    ->prefix('$')
                    ->prefixTag(Inline::SPAN)
                    ->prefixClass('input-group-text')
                    ->suffix('.00')
                    ->suffixTag(Inline::SPAN)
                    ->suffixClass('input-group-text')
                    ->template("<div class=\"input-group\">\n{prefix}\n{tag}\n{suffix}\n</div>"),
                "<div class=\"input-group\">\n<span class=\"input-group-text\">$</span>\n<input id=\"amount\" type=\"text\">\n"
                . "<span class=\"input-group-text\">.00</span>\n</div>",
            ],
            [
                Span::tag()
                    ->content('Literal')
                    ->prefix('P')
                    ->template('{prefix}\n{tag}'),
                "P\n<span>Literal</span>",
            ],
            [
                Span::tag()
                    ->content('CRLF')
                    ->prefix('P')
                    ->suffix('S')
                    ->template("{prefix}\r\n{tag}\r\n{suffix}"),
                "P\n<span>CRLF</span>\nS",
            ],
            [
                Span::tag()
                    ->content('Empty lines')
                    ->template("{prefix}\n\n{tag}\n\n{suffix}"),
                '<span>Empty lines</span>',
            ],
            [
                A::tag()
                    ->href('/')
                    ->content('Unknown')
                    ->template('{tag} {icon}'),
                '<a href="/">Unknown</a> {icon}',
            ],
        ];
    }
}
