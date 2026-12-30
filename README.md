<!-- markdownlint-disable MD041 -->
<p align="center">
    <a href="https://github.com/ui-awesome/html-core" target="_blank">
        <img src="https://raw.githubusercontent.com/ui-awesome/.github/refs/heads/main/logo/ui_awesome.png" alt="UI Awesome" width="25%">
    </a>
    <h1 align="center">Html Core</h1>
    <br>
</p>
<!-- markdownlint-enable MD041 -->

<p align="center">
    <a href="https://github.com/ui-awesome/html-core/actions/workflows/build.yml" target="_blank">
        <img src="https://img.shields.io/github/actions/workflow/status/ui-awesome/html-core/build.yml?style=for-the-badge&label=PHPUnit&logo=github" alt="PHPUnit">
    </a>
    <a href="https://codecov.io/github/ui-awesome/html-core" target="_blank">
        <img src="https://img.shields.io/codecov/c/github/ui-awesome/html-core.svg?style=for-the-badge&logo=codecov&logoColor=white&label=Coverage" alt="Coverage">
    </a>
    <a href="https://dashboard.stryker-mutator.io/reports/github.com/ui-awesome/html-core/main" target="_blank">
        <img src="https://img.shields.io/endpoint?style=for-the-badge&url=https%3A%2F%2Fbadge-api.stryker-mutator.io%2Fgithub.com%2Fui-awesome%2Fhtml-core%2Fmain" alt="Mutation Testing">
    </a>
    <a href="https://github.com/ui-awesome/html-core/actions/workflows/static.yml" target="_blank">
        <img src="https://img.shields.io/github/actions/workflow/status/ui-awesome/html-core/static.yml?style=for-the-badge&label=PHPStan&logo=github" alt="PHPStan">
    </a>
</p>

<p align="center">
    <strong>A type-safe PHP library for standards-compliant HTML tag rendering</strong><br>
    <em>Build and render elements with immutable fluent APIs, tag-name enums and validated attributes.</em>
</p>

## Features

<picture>
    <source media="(max-width: 767px)" srcset="https://raw.githubusercontent.com/ui-awesome/html-core/main/docs/svgs/features-mobile.svg">
    <img src="https://raw.githubusercontent.com/ui-awesome/html-core/main/docs/svgs/features.svg" alt="Feature Overview" style="width: 100%;">
</picture>

### Installation

```bash
composer require ui-awesome/html-core:^0.10
```

### Quick start

#### Rendering HTML tags with enums

Renders begin/end tags and full elements using standards-compliant tag enums.

```php
<?php

declare(strict_types=1);

namespace App;

use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Block, Inline, Voids};

echo Html::begin(Block::DIV, ['class' => 'container']);
// <div class="container">

echo Html::inline(Inline::SPAN, 'Hello');
// <span>Hello</span>

echo Html::end(Block::DIV);
// </div>
```

The enums of `uiawesome\html\core\interop` name the HTML elements. Each tag belongs to one enum:

| Enum            | Elements                                                          |
| --------------- | ----------------------------------------------------------------- |
| `Block`         | Block elements, such as `<div>`, `<form>`, `<h1>` or `<textarea>` |
| `Inline`        | Inline elements, such as `<a>`, `<button>`, `<label>` or `<span>` |
| `Lists`         | `<dd>`, `<dl>`, `<dt>`, `<li>`, `<ol>` and `<ul>`                 |
| `MetadataBlock` | `<noscript>`, `<script>`, `<style>`, `<template>` and `<title>`   |
| `MetadataVoid`  | `<base>`, `<link>` and `<meta>`                                   |
| `Root`          | `<body>`, `<head>` and `<html>`                                   |
| `Table`         | Table elements with content; `<col>` is in `Voids`                |
| `Voids`         | The other void elements, such as `<br>`, `<img>` or `<input>`     |

They are plain string-backed enums: the renderer accepts any `BackedEnum`, so an application can add its own. They do
not cover every element (`<option>` has no case) and do not validate nesting.

#### Rendering a full element

`Html::element()` and `Html::inline()` encode `$content` as text. Pass `encode: false` only for trusted markup, such as
the output of another element.

```php
<?php

declare(strict_types=1);

namespace App;

use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Block, Inline};

echo Html::element(Block::DIV, 'Tea & <coffee>', ['class' => 'note']);
// <div class="note">
// Tea &amp; &lt;coffee&gt;
// </div>

echo Html::element(Block::DIV, Html::inline(Inline::SPAN, 'Tea'), ['class' => 'note'], encode: false);
// <div class="note">
// <span>Tea</span>
// </div>
```

The element classes have one rule for `content()`, `prefix()` and `suffix()`, and so do the icons and labels of a
component: a string is text and is encoded, and an element renders its own markup. Wrap a string with trusted markup in
`Markup`, for example an SVG image that `ui-awesome/svg-sanitizer` returned.

`Markup`, `template()` and a call with `encode: false` encode and check nothing. Purify markup that comes from users
before it reaches any of them, for example with
[`ui-awesome/html-purifier`](https://github.com/ui-awesome/html-purifier):

```php
$html = new \uiawesome\html\purifier\Purifier()->purify($comment);

echo Html::element(Block::DIV, $html, ['class' => 'comment'], encode: false);
```

#### Rendering void elements with structured attributes

Void tags render without closing tags. `Html::void()` accepts only void elements, and the other methods reject them with
`InvalidArgumentException`, so no call can write `</img>` or leave a `<div>` open. Complex attributes (like `class`
arrays and `data` arrays) are rendered via the installed `ui-awesome/html-helper` dependency.

```php
<?php

declare(strict_types=1);

namespace App;

use uiawesome\html\core\Html;
use uiawesome\html\core\interop\Voids;

echo Html::void(
    Voids::IMG,
    [
        'class' => ['void'],
        'data' => ['role' => 'presentation'],
    ],
);

// <img class="void" data-role="presentation">
```

#### Input elements with prefix/suffix templates

Input elements render the input tag with optional prefix and suffix segments through the same template primitives used
by inline elements.

```php
<?php

declare(strict_types=1);

namespace App;

use BackedEnum;
use uiawesome\html\core\element\BaseInput;
use uiawesome\html\core\interop\{Inline, Voids};

final class SearchInput extends BaseInput
{
    protected function getTag(): BackedEnum
    {
        return Voids::INPUT;
    }

    protected function run(): string
    {
        return $this->buildElement();
    }
}

echo SearchInput::tag()
    ->type('search')
    ->name('q')
    ->prefix('Search')
    ->prefixTag(Inline::LABEL)
    ->render();

// <label>Search</label>
// <input name="q" type="search">
```

#### Building custom elements with immutable fluent APIs

Create your own element classes by extending the provided base elements.

```php
<?php

declare(strict_types=1);

namespace App;

use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;
use BackedEnum;

final class Div extends BaseBlock
{
    protected function getTag(): BackedEnum
    {
        return Block::DIV;
    }
}

echo Div::tag()
    ->class('card')
    ->content('Content')
    ->render();

// <div class="card">
// Content
// </div>
```

`BaseBlock` and `BaseInline` implement `ContentInterface`. Use `$element->clearContent()` to obtain an empty-content
clone without changing attributes or the original instance. Chain `->content($text, $element)` to append text, which is
encoded, and elements. Calling `content('')` alone does not clear existing content.

#### Attributes and state in your own classes

The setters of the elements are traits. Add the ones that an element needs. They reject the values that the HTML, ARIA
and BCP 47 specifications do not allow. The element bases already have the global attributes, such as `id()`, `title()`
or `popover()`.

```php
<?php

declare(strict_types=1);

namespace App;

use BackedEnum;
use uiawesome\html\core\attribute\{HasHreflang, HasRel, HasTarget};
use uiawesome\html\core\attribute\values\Target;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;

final class Link extends BaseInline
{
    use HasHreflang;
    use HasRel;
    use HasTarget;

    protected function getTag(): BackedEnum
    {
        return Inline::A;
    }
}

echo Link::tag()
    ->addAttribute('href', '/es')
    ->hreflang('es')
    ->rel('noopener noreferrer')
    ->target(Target::BLANK)
    ->content('Español')
    ->render();
// <a href="/es" rel="noopener noreferrer" hreflang="es" target="_blank">Español</a>
```

`hreflang('en_US')` throws `InvalidArgumentException`, because a language tag has no underscore. `null` removes an
attribute. An empty string renders nothing either, as in `title('')`, and throws where a value is required, as in
`id('')`; only a few attributes, such as `lang=""`, render it. See the
[attributes guide](https://github.com/ui-awesome/html-core/blob/main/docs/attributes.md) for the rules, and the
[mixins guide](https://github.com/ui-awesome/html-core/blob/main/docs/mixins.md) for the traits that store attributes,
content, templates, labels, containers, prefixes and suffixes.

#### Nested rendering with `begin()` / `end()`

Block elements support stack-based begin/end rendering, with protection against mismatched tags.

```php
<?php

declare(strict_types=1);

namespace App;

use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;
use BackedEnum;

final class Div extends BaseBlock
{
    protected function getTag(): BackedEnum
    {
        return Block::DIV;
    }
}

echo Div::tag()->begin();
echo 'Nested Content';
echo Div::end();

// <div>
// Nested Content
// </div>
```

#### Inline elements with prefix/suffix and templates

Inline elements can render prefix and suffix segments, optionally wrapped in their own tags.

```php
<?php

declare(strict_types=1);

namespace App;

use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;
use BackedEnum;

final class Span extends BaseInline
{
    protected function getTag(): BackedEnum
    {
        return Inline::SPAN;
    }
}

echo Span::tag()
    ->content('Content')
    ->prefix('Prefix')
    ->prefixTag(Inline::STRONG)
    ->suffix('Suffix')
    ->suffixTag(Inline::EM)
    ->render();

// <strong>Prefix</strong>
// <span>Content</span>
// <em>Suffix</em>
```

#### Themes

A [`ui-awesome/theme`](https://github.com/ui-awesome/theme) object answers how the named parts of a page look. `theme()`
applies its answers to an element: CSS classes, attributes, or a recipe that also calls the setters of the element.

```php
<?php

declare(strict_types=1);

namespace App;

use BackedEnum;
use uiawesome\html\core\element\BaseInline;
use uiawesome\theme\{Recipe, Theme};
use uiawesome\html\core\interop\Inline;

enum Part
{
    case LARGE;
    case MENU;
}

final class Toggle extends BaseInline
{
    protected function getTag(): BackedEnum
    {
        return Inline::BUTTON;
    }
}

$theme = Theme::of(
    Part::class,
    static fn(Part $part): Recipe|string => match ($part) {
        Part::LARGE => 'btn-lg',
        Part::MENU => new Recipe(
            Toggle::class,
            ['class' => 'btn', 'aria' => ['haspopup' => 'menu']],
            static fn(Toggle $toggle): Toggle => $toggle
                ->suffix('v')
                ->suffixTag(Inline::SMALL),
        ),
    },
);

echo Toggle::tag()
    ->theme($theme, Part::MENU, Part::LARGE)
    ->id('export')
    ->content('Export')
    ->render();
// <button class="btn btn-lg" id="export" aria-haspopup="menu">Export</button>
// <small>v</small>
```

The element takes the answers when it renders, so the order of the calls does not matter: class-level defaults come
first, then the theme, then what the caller sets; a value equal to the class-level default counts as not set. Classes
add up, and `title(null)` or `class(null)` removes what the theme gives. A recipe sees the element as the caller left
it, and fills only the settings that the caller did not make.

The same theme serves templates and bulk markup. Ask it for attributes and pass them to the renderer:

```php
echo Html::begin(Block::DIV, $theme->attributes([Part::MENU, Part::LARGE], ['id' => 'menu']));
```

See the [guides of `ui-awesome/theme`](https://github.com/ui-awesome/theme#documentation) for composing themes,
overriding single parts, and light and dark mode.

#### Class-level defaults with `loadDefault()`

Override `loadDefault()` to give a tag class its own defaults. `tag()` applies them.

```php
<?php

declare(strict_types=1);

namespace App;

use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;
use BackedEnum;

final class Container extends BaseBlock
{
    protected function getTag(): BackedEnum
    {
        return Block::DIV;
    }

    protected function loadDefault(): static
    {
        return parent::loadDefault()->class('container');
    }
}

echo Container::tag()->render();
// <div class="container">
// </div>

echo Container::tag()->class('container-fluid')->render();
// <div class="container container-fluid">
// </div>
```

#### Extensibility

This library is agnostic and designed to be extended. You can define your own tag collections (for example, for SVG,
MathML, or Web Components) with custom string-backed enums.

- `Html::element()` handles generic open/content/close rendering.
- `Html::inline()` handles inline rendering.
- `Html::void()` handles void rendering.

You can create a custom enum for your specific domain and use it with `html-core`. An element class of another
vocabulary extends `BaseContainer`, which has `begin()`, `end()` and only the attributes that HTML and SVG share.

```php
enum SvgTag: string
{
    case SVG = 'svg';
    case G = 'g';
    // ... add other SVG block tags as needed
}

// now you can use it with the Html renderer or your custom classes
echo Html::element(SvgTag::G, '...');
// <g>
// ...
// </g>
```

## Benchmark

[![Tally](https://img.shields.io/github/actions/workflow/status/ui-awesome/html-core/benchmark.yml?style=for-the-badge&label=Tally&logo=github)](https://github.com/ui-awesome/html-core/actions/workflows/benchmark.yml)
[![PHPBench](https://img.shields.io/github/actions/workflow/status/ui-awesome/html-core/benchmark.yml?style=for-the-badge&label=PHPBench&logo=github)](https://github.com/ui-awesome/html-core/actions/workflows/benchmark.yml)

Version `0.10.0`, measured alone. It ran on one Ryzen 5 5600X with PHP `8.6.0`, OPcache enabled and JIT disabled. Time
is the PHPBench mode of ten iterations; instructions are counted by Tally under Valgrind and do not depend on the load
of the machine.

| Workload                                                | Time (µs) | Instructions |    Memory |
| ------------------------------------------------------- | --------: | -----------: | --------: |
| Page of 1,000 elements, built and rendered              |   3,984.6 |     27.150 M |  65.1 KiB |
| 40 product cards of 15 elements                         |   1,627.1 |     13.450 M |  36.5 KiB |
| 150 blocks built with eight setters, rendered           |   1,067.6 |      9.321 M |  39.1 KiB |
| 150 text inputs with a label, built and rendered        |   2,082.5 |     17.670 M |  57.6 KiB |
| 400 block elements rendered                             |     524.0 |      4.822 M |  45.2 KiB |
| 240 blocks opened and closed with `begin()` and `end()` |     673.8 |      5.502 M |  32.6 KiB |
| 120 elements with parts of a theme, rendered            |     942.3 |      6.589 M |  22.7 KiB |
| 400 elements created with `tag()`                       |     129.6 |      1.324 M | 126.2 KiB |

Each row is one batch, and the time is for the whole batch. There is no comparison with `0.9.2`, because `0.10.0`
absorbs four packages, replaces the theme and `html()` methods, and the old version cannot run these cases. See the
[methodology and results](https://github.com/ui-awesome/html-core/blob/main/docs/benchmark.md) for all 38 cases and what
the numbers do not show.

## Documentation

Practical guides for the attribute and state traits, for upgrading the package and for its development checks.

- [Attributes Guide](https://github.com/ui-awesome/html-core/blob/main/docs/attributes.md)
- [Mixins Guide](https://github.com/ui-awesome/html-core/blob/main/docs/mixins.md)
- ⬆️ [Upgrade Guide](UPGRADE.md)
- 🧪 [Testing Guide](https://github.com/ui-awesome/html-core/blob/main/docs/testing.md)
- 📊 [Benchmark](https://github.com/ui-awesome/html-core/blob/main/docs/benchmark.md)

The guides and the [API reference](https://yii2-framework.github.io/docs/extensions/html-core/reference/) generated from
the PHPDoc in `src/` are published at <https://yii2-framework.github.io/docs/extensions/html-core/>.

## AI assistance

AI agents: read the [documentation index](https://yii2-framework.github.io/docs/llms.txt) and fetch the Markdown version
of a page by appending `index.md` to its URL. The
[AI agents guide](https://github.com/yii2-framework/docs/blob/main/src/content/docs/project/ai-agents.md) covers skill
installation, client setup and verification.

- 🤖 [`ui-awesome-html-core` skill](https://github.com/ui-awesome/html-core/blob/main/docs/agents.md): custom block,
  inline, input and void elements, the `Html` renderer, tag-name enums, attribute and state traits, block begin/end
  rendering, class-level defaults and themes.

See the [repository guides](#documentation), the [skill source](skills/ui-awesome-html-core/SKILL.md), the source PHPDoc
and the [changelog](CHANGELOG.md).

## Package information

[![PHP](https://img.shields.io/badge/%3E%3D8.4-777BB4.svg?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/releases/8.4/en.php)
[![Latest Stable Version](https://img.shields.io/packagist/v/ui-awesome/html-core.svg?style=for-the-badge&logo=packagist&logoColor=white&label=Stable)](https://packagist.org/packages/ui-awesome/html-core)
[![Total Downloads](https://img.shields.io/packagist/dt/ui-awesome/html-core.svg?style=for-the-badge&logo=composer&logoColor=white&label=Downloads)](https://packagist.org/packages/ui-awesome/html-core)

## Project status

[![PHPStan Level Max](https://img.shields.io/badge/PHPStan-Level%20Max-4F5D95.svg?style=for-the-badge&logo=github&logoColor=white)](https://github.com/ui-awesome/html-core/actions/workflows/static.yml)
[![Quality](https://img.shields.io/github/actions/workflow/status/ui-awesome/html-core/quality.yml?style=for-the-badge&label=Quality&logo=github)](https://github.com/ui-awesome/html-core/actions/workflows/quality.yml)
[![StyleCI](https://img.shields.io/badge/dynamic/xml?url=https%3A%2F%2Fgithub.styleci.io%2Frepos%2F779611775%2Fshield%3Fbranch%3Dmain&query=%2F%2F*%5Blocal-name%28%29%3D%27text%27%5D%5B2%5D&label=StyleCI&style=for-the-badge&logo=github&logoColor=white&color=4F5D95)](https://github.styleci.io/repos/779611775?branch=main)

## Security

[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/ui-awesome/html-core/badge?style=for-the-badge)](https://scorecard.dev/viewer/?uri=github.com/ui-awesome/html-core)
[![Zizmor](https://img.shields.io/github/actions/workflow/status/ui-awesome/html-core/security.yml?style=for-the-badge&label=Zizmor&logo=github)](https://github.com/ui-awesome/html-core/actions/workflows/security.yml)

## Built with AI

[![Built with Claude Code](https://img.shields.io/badge/Built%20with-Claude%20Code-D97757.svg?style=for-the-badge&logo=claude&logoColor=white)](https://claude.com/claude-code)
[![Built with Codex](https://img.shields.io/badge/Built%20with-Codex-10A37F.svg?style=for-the-badge&logo=openaigym&logoColor=white)](https://openai.com/codex)
[![Reviewed by CodeRabbit](https://img.shields.io/badge/Reviewed%20by-CodeRabbit-FF570A.svg?style=for-the-badge&logo=coderabbit&logoColor=white)](https://www.coderabbit.ai)

## Our social networks

[![Follow on X](https://img.shields.io/badge/-Follow%20on%20X-1DA1F2.svg?style=for-the-badge&logo=x&logoColor=white&labelColor=000000)](https://x.com/Terabytesoftw)
[![Follow on Facebook](https://img.shields.io/badge/-Follow%20on%20Facebook-1877F2.svg?style=for-the-badge&logo=facebook&logoColor=white&labelColor=000000)](https://www.facebook.com/wilmer.arambula.9)

## License

[![License](https://img.shields.io/badge/License-BSD--3--Clause-brightgreen.svg?style=for-the-badge&logo=opensourceinitiative&logoColor=white&labelColor=555555)](LICENSE)
