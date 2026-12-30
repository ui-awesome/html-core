<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\support;

use Error;
use InvalidArgumentException;
use uiawesome\html\core\benchmarks\support\stub\{
    A,
    Input,
};
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Block, Inline, Lists};
use UnexpectedValueException;

use function array_column;
use function array_keys;
use function count;
use function sprintf;
use function var_export;

/**
 * Deterministic inputs shared by the Tally and PHPBench suites.
 *
 * Every case is a batch of calls to the public API of the package, built from literals and fixed arithmetic, without
 * randomness or the clock, so each run measures the same work. The elements are the small classes of
 * {@see \uiawesome\html\core\benchmarks\support\stub}, built on the base elements as consumer packages build theirs.
 * The cases weigh the hot path of those packages: creating elements through `tag()`, immutable setter chains and
 * rendering, followed by begin/end rendering, nesting, templates, the `Html` renderer, themes, the lifecycle
 * hooks and the exceptions that callers can hit. `page` renders 1,000 elements of mixed shapes.
 *
 * The shortest paths have one case each for the work they skip: blocks without attributes, blocks rendered while
 * another block is open, inline and input elements that need the template for a single reason (a custom template, a
 * prefix or suffix, or extra token values), and `tag()` on an abstract class.
 *
 * This class has the table of cases and runs them. The data and the calls live in one class for each subject, such as
 * {@see ChainCases}: a method named after the case lists distinct inputs with the exact output each one must return,
 * and the other methods make one call for each input. To add a case, write its data method there, and add its row to
 * the table and to {@see pairs()}.
 *
 * The inputs are repeated so that the batch does enough work for a stable count. {@see verify()} runs the batch once, outside the measured region, and compares every
 * output, so a benchmark cannot silently measure an error path.
 */
final class Corpus
{
    /**
     * @var array<string, array{string, int}> Operation and number of repetitions of each case, keyed by its name.
     */
    private const array CASES = [
        'tag-create' => [
            'tag-create',
            40,
        ],
        'tag-defaults' => [
            'tag-defaults',
            25,
        ],
        'tag-create-input' => [
            'tag-create',
            100,
        ],
        'tag-create-plain' => [
            'tag-create',
            100,
        ],
        'chain-block' => [
            'chain-block',
            25,
        ],
        'chain-inline' => [
            'chain-inline',
            25,
        ],
        'chain-input' => [
            'chain-input',
            25,
        ],
        'chain-void' => [
            'chain-void',
            25,
        ],
        'chain-global-attributes' => [
            'chain-global-attributes',
            25,
        ],
        'chain-attributes' => [
            'chain-attributes',
            25,
        ],
        'render-block' => [
            'render',
            50,
        ],
        'render-inline' => [
            'render',
            50,
        ],
        'render-input' => [
            'render',
            50,
        ],
        'render-void' => [
            'render',
            50,
        ],
        'render-block-plain' => [
            'render',
            50,
        ],
        'render-block-inside-begin' => [
            'render-inside-begin',
            25,
        ],
        'begin-end' => [
            'begin-end',
            40,
        ],
        'begin-end-nested' => [
            'begin-end-nested',
            25,
        ],
        'nested-children' => [
            'nested-children',
            10,
        ],
        'template-variations' => [
            'render',
            50,
        ],
        'template-token-values' => [
            'render',
            50,
        ],
        'template-custom' => [
            'render',
            50,
        ],
        'template-prefix-suffix' => [
            'render',
            50,
        ],
        'template-default-token-values' => [
            'render',
            50,
        ],
        'html-element' => [
            'html-element',
            40,
        ],
        'html-inline' => [
            'html-inline',
            50,
        ],
        'html-void' => [
            'html-void',
            50,
        ],
        'html-begin-end' => [
            'html-begin-end',
            40,
        ],
        'theme-apply' => [
            'theme-apply',
            20,
        ],
        'theme-attributes' => [
            'theme-attributes',
            50,
        ],
        'theme-compose' => [
            'theme-compose',
            20,
        ],
        'events-default-hooks' => [
            'render',
            50,
        ],
        'events-custom-hooks' => [
            'render',
            50,
        ],
        'exception-theme' => [
            'exception',
            40,
        ],
        'exception-begin-end' => [
            'exception',
            40,
        ],
        'page' => [
            'page',
            1,
        ],
        'nesting-deep-content' => [
            'nesting-deep-content',
            2,
        ],
        'nesting-deep-begin-end' => [
            'begin-end-nested',
            2,
        ],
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
     * Runs the batch of a case through the public API.
     *
     * @param string $case Case name from {@see caseNames()}.
     * @param list<mixed> $batch Batch from {@see batch()}.
     *
     * @throws InvalidArgumentException if the name is unknown.
     *
     * @return list<mixed> Output of every call, in the order of the batch.
     */
    public static function run(string $case, array $batch): array
    {
        return match (self::definition($case)[0]) {
            'begin-end' => NestingCases::renderBeginEnd($batch),
            'begin-end-nested' => NestingCases::renderNestedBeginEnd($batch),
            'chain-attributes' => ChainCases::buildAttributeChains($batch),
            'chain-block' => ChainCases::buildBlockChains($batch),
            'chain-global-attributes' => ChainCases::buildGlobalAttributeChains($batch),
            'chain-inline' => ChainCases::buildInlineChains($batch),
            'chain-input' => ChainCases::buildInputChains($batch),
            'chain-void' => ChainCases::buildVoidChains($batch),
            'exception' => LifecycleCases::catchExceptions($batch),
            'html-begin-end' => HtmlCases::renderHtmlBeginEnd($batch),
            'html-element' => HtmlCases::renderHtmlElements($batch),
            'html-inline' => HtmlCases::renderHtmlInline($batch),
            'html-void' => HtmlCases::renderHtmlVoid($batch),
            'nested-children' => NestingCases::renderCards($batch),
            'nesting-deep-content' => NestingCases::renderNestedContent($batch),
            'page' => PageCases::renderPages($batch),
            'render' => RenderCases::renderElements($batch),
            'render-inside-begin' => RenderCases::renderInsideBegin($batch),
            'tag-create' => TagCases::createTags($batch),
            'theme-apply' => ThemeCases::applyThemes($batch),
            'theme-attributes' => ThemeCases::renderThemedMarkup($batch),
            'theme-compose' => ThemeCases::composeThemes($batch),
            default => TagCases::createTagsWithDefaults($batch),
        };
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
     * Returns the operation and the number of repetitions of a case.
     *
     * @throws InvalidArgumentException if the name is unknown.
     *
     * @return array{string, int}
     */
    private static function definition(string $case): array
    {
        return self::CASES[$case] ?? throw new InvalidArgumentException(
            sprintf('Unknown case "%s".', $case),
        );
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
            'begin-end' => NestingCases::beginEnd(),
            'begin-end-nested' => NestingCases::beginEndNested(),
            'chain-attributes' => ChainCases::chainAttributes(),
            'chain-block' => ChainCases::chainBlock(),
            'chain-global-attributes' => ChainCases::chainGlobalAttributes(),
            'chain-inline' => ChainCases::chainInline(),
            'chain-input' => ChainCases::chainInput(),
            'chain-void' => ChainCases::chainVoid(),
            'events-custom-hooks' => LifecycleCases::eventsCustomHooks(),
            'events-default-hooks' => LifecycleCases::eventsDefaultHooks(),
            'exception-begin-end' => LifecycleCases::exceptionBeginEnd(),
            'exception-theme' => LifecycleCases::exceptionTheme(),
            'html-begin-end' => HtmlCases::htmlBeginEnd(),
            'html-element' => HtmlCases::htmlElement(),
            'html-inline' => HtmlCases::htmlInline(),
            'html-void' => HtmlCases::htmlVoid(),
            'nested-children' => NestingCases::nestedChildren(),
            'nesting-deep-begin-end' => NestingCases::nestingDeepBeginEnd(),
            'nesting-deep-content' => NestingCases::nestingDeepContent(),
            'page' => PageCases::page(),
            'render-block' => RenderCases::renderBlock(),
            'render-block-inside-begin' => RenderCases::renderBlockInsideBegin(),
            'render-block-plain' => RenderCases::renderBlockPlain(),
            'render-inline' => RenderCases::renderInline(),
            'render-input' => RenderCases::renderInput(),
            'render-void' => RenderCases::renderVoid(),
            'tag-create' => TagCases::tagCreate(),
            'tag-create-input' => TagCases::tagCreateInput(),
            'tag-create-plain' => TagCases::tagCreatePlain(),
            'tag-defaults' => TagCases::tagDefaults(),
            'template-custom' => TemplateCases::templateCustom(),
            'template-default-token-values' => TemplateCases::templateDefaultTokenValues(),
            'template-prefix-suffix' => TemplateCases::templatePrefixSuffix(),
            'template-token-values' => TemplateCases::templateTokenValues(),
            'template-variations' => TemplateCases::templateVariations(),
            'theme-apply' => ThemeCases::themeApply(),
            'theme-attributes' => ThemeCases::themeAttributes(),
            'theme-compose' => ThemeCases::themeCompose(),
            default => throw new InvalidArgumentException(sprintf('Unknown case "%s".', $case)),
        };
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
}
