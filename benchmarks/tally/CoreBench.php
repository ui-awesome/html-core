<?php

declare(strict_types=1);

namespace uiawesome\html\core\benchmarks\tally;

use Tally\Attribute\{Before, DataProvider, Warmup};
use uiawesome\html\core\benchmarks\support\Corpus;

/**
 * Counts the work of every case of the shared corpus, each a batch of calls to the public API of the package.
 *
 * {@see Corpus} for the cases, the code path each one stresses and the output each one must return.
 */
#[Warmup(1)]
final class CoreBench
{
    /**
     * @var list<mixed> Batch that {@see prepare()} built.
     */
    private array $batch = [];

    /**
     * Runs the batch of a case.
     *
     * @param string $case Name of the case that {@see prepare()} built.
     *
     * @return list<mixed> Output of every call.
     */
    #[DataProvider('cases')]
    public function benchCase(string $case): array
    {
        return Corpus::run($case, $this->batch);
    }

    /**
     * Provides every case of the corpus, keyed by name.
     *
     * @phpstan-return iterable<string, array{string}>
     */
    public static function cases(): iterable
    {
        foreach (Corpus::caseNames() as $name) {
            yield $name => [$name];
        }
    }

    /**
     * Builds the batch outside the counted region and checks that every call returns its expected output.
     *
     * @param string $case Name of the case to build.
     */
    #[Before]
    public function prepare(string $case): void
    {
        $this->batch = Corpus::batch($case);

        Corpus::verify($case, $this->batch);
    }
}
