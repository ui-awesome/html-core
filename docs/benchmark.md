# Benchmark

On 30 December 2026 we measured version `0.10.0` of the core package on one desktop. The results describe these inputs
on this machine. They are not a comparison with other libraries.

There is no comparison with version `0.9.2`. `0.10.0` absorbs `html-attribute`, `html-contracts`, `html-interop` and
`html-mixin`, takes its themes from `ui-awesome/theme` and replaces `html()`. The elements and the theme of the suite
use that API, so the old version cannot run them.

## Results

All 38 cases of the suite ran and returned their exact expected output. Instructions are counted by
[Tally](https://github.com/phpstan/tally) under Valgrind. The same code gives the same count in every run. Time is the
mode of ten iterations in [PHPBench](https://github.com/phpbench/phpbench), in **microseconds** for the whole batch. Its
relative standard deviation was between 0.4% and 4.0% in this run. Memory is the peak heap that Tally reports.

| Case                            | Inputs | Time (µs) | Instructions |    Memory |
| ------------------------------- | -----: | --------: | -----------: | --------: |
| `begin-end`                     |    240 |     673.8 |      5.502 M |  32.6 KiB |
| `begin-end-nested`              |    100 |     855.1 |      7.217 M |  22.3 KiB |
| `chain-attributes`              |    125 |     733.2 |      6.361 M |  20.6 KiB |
| `chain-block`                   |    150 |   1,067.6 |      9.321 M |  39.1 KiB |
| `chain-global-attributes`       |    125 |   1,703.5 |     15.190 M |  39.1 KiB |
| `chain-inline`                  |    150 |   1,339.9 |     11.320 M |  37.9 KiB |
| `chain-input`                   |    150 |   2,082.5 |     17.670 M |  57.6 KiB |
| `chain-void`                    |    150 |     838.6 |      8.194 M |  35.0 KiB |
| `events-custom-hooks`           |    250 |     398.0 |      3.807 M |  35.7 KiB |
| `events-default-hooks`          |    250 |     242.1 |      2.396 M |  29.9 KiB |
| `exception-begin-end`           |    200 |     412.9 |      4.439 M | 126.0 KiB |
| `exception-theme`               |    160 |     224.4 |      2.932 M |  99.6 KiB |
| `html-begin-end`                |    320 |     322.0 |      3.189 M |  40.5 KiB |
| `html-element`                  |    320 |     264.1 |      2.508 M |  34.0 KiB |
| `html-inline`                   |    400 |     328.0 |      3.410 M |  40.6 KiB |
| `html-void`                     |    400 |     529.1 |      5.103 M |  41.8 KiB |
| `nested-children`               |     40 |   1,627.1 |     13.450 M |  36.5 KiB |
| `nesting-deep-begin-end`        |      2 |     436.1 |      4.304 M |  14.3 KiB |
| `nesting-deep-content`          |      2 |     379.6 |      3.236 M |   9.8 KiB |
| `page`                          |    100 |   3,984.6 |     27.150 M |  65.1 KiB |
| `render-block`                  |    400 |     524.0 |      4.822 M |  45.2 KiB |
| `render-block-inside-begin`     |    100 |     482.7 |      4.032 M |  16.9 KiB |
| `render-block-plain`            |    400 |     216.7 |      2.334 M |  32.0 KiB |
| `render-inline`                 |    400 |     937.1 |      8.698 M |  48.3 KiB |
| `render-input`                  |    300 |   1,028.1 |      9.549 M |  47.6 KiB |
| `render-void`                   |    300 |     424.7 |      4.113 M |  33.9 KiB |
| `tag-create`                    |    400 |     129.6 |      1.324 M | 126.2 KiB |
| `tag-create-input`              |    100 |      69.1 |      704.5 K |  60.9 KiB |
| `tag-create-plain`              |    100 |      14.4 |      175.8 K |  23.8 KiB |
| `tag-defaults`                  |    200 |   1,072.3 |      8.003 M |  31.2 KiB |
| `template-custom`               |    300 |     654.9 |      5.996 M |  36.7 KiB |
| `template-default-token-values` |    200 |     549.7 |      5.517 M |  27.7 KiB |
| `template-prefix-suffix`        |    300 |     782.9 |      7.270 M |  37.6 KiB |
| `template-token-values`         |    300 |   1,381.1 |     13.360 M |  64.7 KiB |
| `template-variations`           |    400 |     745.1 |      7.026 M |  42.2 KiB |
| `theme-apply`                   |    120 |     942.3 |      6.589 M |  22.7 KiB |
| `theme-attributes`              |    200 |     390.7 |      3.596 M |  25.8 KiB |
| `theme-compose`                 |     40 |   1,249.9 |     11.390 M |  84.0 KiB |

On every pull request the `tally` job compares these cases with the base commit and fails when one executes more than 2%
more instructions.

## What the cases do

Every case is a batch of inputs for the public API, built from literals without randomness or the clock. The "Inputs"
column is the number of inputs in the batch. One input can make many calls: a chain of setters, a card of 15 elements,
or a block of 10 elements of the page. The elements are small classes that extend the base elements, as consumer
packages do.

- `page` builds and renders navigation lists, cards, forms, tables and alerts: 100 blocks and 1,000 elements.
- `tag-*` create elements, with and without class defaults. `tag-defaults` also renders them.
- `chain-*` create an element, call a chain of setters and render it.
- `render-*`, `template-*` and `events-*` render elements that already exist: plain ones, with templates and tokens, and
  with the lifecycle hooks.
- `begin-end*`, `nested-children` and `nesting-*` render elements inside other elements. The two `nesting-*` cases nest
  100 elements.
- `html-*` call the `Html` renderer without an element object.
- `theme-*` apply a theme to elements, ask it for attributes and compose it. `exception-*` run calls that throw.

The [testing guide](testing.md#benchmarks-tally-and-phpbench) describes the suite and how to run it.

## Software

| Component   | Version                                                            |
| ----------- | ------------------------------------------------------------------ |
| PHP         | `8.6.0` (CLI, NTS), OPcache enabled in shared memory, JIT disabled |
| HTML helper | `0.9.0`                                                            |
| Theme       | `0.1.0`                                                            |
| Tally       | `1.0.2`                                                            |
| PHPBench    | `1.7.1`                                                            |
| Kernel      | Linux `7.3`                                                        |
| CPU         | AMD Ryzen 5 5600X, 6 cores                                         |

Both tools use the configuration of the repository (`tally.php`, `phpbench.json`).

## How the version was measured

The numbers come from the working tree of the release, with the working trees of the HTML helper and the theme. The
suite checks the exact output of every case before it measures.

```bash
vendor/bin/tally run
vendor/bin/phpbench run --report=aggregate --iterations=10
```

The benchmark class declares five iterations; we ran ten, each after one warm-up, with 100 revolutions for the small
cases and 10 for the large ones. Tally ran once: its counts do not vary between runs.

## Measurement limits

- One machine and one PHP version. Instruction counts and times depend on the PHP build and the machine, so other
  systems give other absolute numbers.
- The elements are measured alone. A real page also runs a framework, templates and I/O.
- JIT was disabled, as in the CI jobs. With JIT enabled the numbers would differ.
- Instruction counts do not see cache misses or branch prediction. Tally's cycle estimate does in part, and it is in the
  job summary of every pull request, not in this table.

[Back to documentation](../README.md#documentation)
