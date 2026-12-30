# Attributes

Every setter of an HTML attribute is a trait. The element bases use `HasGlobalAttributes`, which has all the global
ones; add the others to the elements that have them. `HasSharedAttributes` is the part of the global attributes that SVG
elements also accept.

| Namespace                                  | Contents                                                                         |
| ------------------------------------------ | -------------------------------------------------------------------------------- |
| `uiawesome\html\core\attribute`            | Attributes of some elements, such as `HasHreflang`, `HasRel` and `CanBeDisabled` |
| `uiawesome\html\core\attribute\global`     | Attributes of every element, ARIA, `data-*`, events and microdata                |
| `uiawesome\html\core\attribute\values`     | Enums of attribute names and of attribute values                                 |
| `uiawesome\html\core\attribute\validation` | `AttributeValidator` and `Syntax`, the grammars of open values                   |

The traits need [`HasAttributes`](mixins.md#attributes), which stores the values. They also work in a class that is not
an element:

```php
<?php

declare(strict_types=1);

namespace App;

use uiawesome\html\helper\Attributes;
use uiawesome\html\core\attribute\global\{HasClass, HasData, HasId};
use uiawesome\html\core\attribute\HasRel;
use uiawesome\html\core\attribute\values\Rel;
use uiawesome\html\core\mixin\HasAttributes;

final class LinkAttributes
{
    use HasAttributes;
    use HasClass;
    use HasData;
    use HasId;
    use HasRel;

    public function render(): string
    {
        return Attributes::render($this->getAttributes());
    }
}

$attributes = new LinkAttributes()
    ->id('documentation')
    ->class('nav-link')
    ->class('is-active')
    ->rel(Rel::NOOPENER)
    ->addDataAttribute('tracking', 'docs');

echo '<a' . $attributes->render() . ' href="/docs">Documentation</a>';
// <a class="nav-link is-active" id="documentation" rel="noopener" data-tracking="docs" href="/docs">Documentation</a>
```

## Setting and removing values

- A setter replaces the value of its attribute, and `null` removes it.
- `class()` adds classes to the existing ones. `class($value, true)` replaces them.
- `ariaAttributes()`, `dataAttributes()` and `events()` update the keys that they receive and keep the others. The key
  can omit the `aria-`, `data-` or `on` prefix.
- An attribute has one key, its full name. `attributes(['aria' => ['label' => 'Close']])` sets `aria-label`, and so do
  `addAriaAttribute()`, a theme and a recipe, so the last value wins. Read it with `getAttribute('aria-label')`.
- `attributes()` and `addAttribute()` do not validate. A boolean for an enumerated attribute renders its keyword, such
  as `draggable="true"`; the
  [examples of `ui-awesome/html-helper`](https://github.com/ui-awesome/html-helper/blob/main/docs/examples.md) list
  them.
- A setter accepts any enum. A backed enum gives its value and a pure enum gives its name.

## Validation

Setters check the values that the HTML, ARIA and BCP 47 specifications define, and throw `InvalidArgumentException` for
any other. `null` always passes and removes the attribute.

An empty string renders nothing: `title('')`, `rel('')` and `addDataAttribute('id', '')` add no attribute. It wins over
a theme as any other value does, so `title('')` also leaves out the title of a theme, but `class('')` adds no class and
keeps the others. There are two exceptions:

- It renders where the HTML standard gives it a meaning, such as `lang=""`, for an unknown language, or `value=""`. The
  examples of `ui-awesome/html-helper` list those attributes.
- It throws where a value is required:
  - A keyword, in `as()`, `autocapitalize()`, `autocorrect()`, `charset()`, `contentEditable()`, `crossorigin()`,
    `decoding()`, `dir()`, `draggable()`, `fetchpriority()`, `hidden()`, `httpEquiv()`, `inputMode()`, `popover()`,
    `referrerpolicy()`, `spellcheck()`, `translate()` and `type()`. Where HTML gives the empty string a state, write the
    keyword of that state, such as `crossorigin('anonymous')` or `popover('auto')`.
  - A number or at least one character, in `form()`, `hreflang()`, `id()`, `imagesizes()`, `imagesrcset()`,
    `itemProp()`, `itemType()`, `name()`, `role()`, `src()`, `tabIndex()` and `target()`.

An attribute without a value takes `true`, as in `download(true)` or `addAttribute('x-data', true)`. In `data-*` and
`aria-*` attributes, `true` is the text `true`: `addDataAttribute('menu', true)` renders `data-menu="true"`.

Attributes with a closed list of keywords accept the keywords in any letter case, for example `charset('UTF-8')`: `as`,
`autocapitalize`, `autocorrect`, `blocking`, `charset`, `contenteditable`, `crossorigin`, `decoding`, `dir`,
`draggable`, `fetchpriority`, `hidden`, `http-equiv`, `inputmode`, `popover`, `referrerpolicy`, `spellcheck`,
`translate` and `type`. An enum in `values` holds the keywords of each one, except `spellcheck`, which takes a boolean
or its name.

Attributes with an open value follow a grammar. Where an enum exists, it holds common values only:

| Setter                            | Valid values                                                            | Rejected examples                 |
| --------------------------------- | ----------------------------------------------------------------------- | --------------------------------- |
| `accesskey()`                     | Single characters separated by spaces                                   | `save`                            |
| `for()`, `itemRef()`              | IDs separated by spaces, each one once                                  | `price price`                     |
| `form()`                          | One ID                                                                  | `my form`                         |
| `hreflang()`, `lang()`            | BCP 47 language tags, such as `eu`, `gl-ES` or `zh-Hant-TW`             | `en_US`                           |
| `id()`                            | Text without whitespace                                                 | `main content`                    |
| `integrity()`                     | `sha256-`, `sha384-` or `sha512-` digests in base64                     | `md5-abc`                         |
| `itemProp()`                      | Absolute URLs, or names without a full stop or a colon                  | `user.name`                       |
| `itemType()`                      | Absolute URLs                                                           | `Person`                          |
| `name()` of a form control        | Any text that is not empty                                              | `isindex`                         |
| `rel()` with the `Rel` enum       | Any link type, and several of them, such as `noopener noreferrer`       | `noopener,noreferrer`, `shortcut` |
| `role()` with the `Role` enum     | Concrete roles of any ARIA module, in lowercase, in order of preference | `widget`, `section`, `Button`     |
| `tabIndex()`                      | Integers                                                                | `+5`, `1.5`                       |
| `target()` with the `Target` enum | Names without a leading underscore, and the four keywords               | `_new`                            |

`src()`, `imagesizes()` and `imagesrcset()` reject only a blank value. The other setters, such as `media()`, `style()`,
`value()` and the event setters, accept any value. Encoding a value does not make it safe: check URLs, CSS and event
handlers that come from users.

## Custom setters

Call `AttributeValidator` instead of writing a new check. Every method accepts `null`.

| Method           | Accepts                                                                            |
| ---------------- | ---------------------------------------------------------------------------------- |
| `integer()`      | Integers without a sign, from a minimum of `0` by default to an optional maximum   |
| `keyword()`      | One case of a string-backed enum in any letter case                                |
| `keywords()`     | Unique cases of a string-backed enum separated by spaces, or none                  |
| `number()`       | Floating-point numbers of the HTML standard, with an optional minimum              |
| `syntax()`       | Values that match a case of `Syntax`; also an empty string with `allowEmpty: true` |
| `uniqueTokens()` | Values that match a case of `Syntax` for lists and repeat no token                 |

```php
<?php

declare(strict_types=1);

namespace App;

use Stringable;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

trait HasHeaders
{
    use HasAttributes;

    public function headers(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::uniqueTokens($value, Syntax::UNIQUE_IDS, 'headers');

        return $this->addAttribute('headers', $value);
    }
}

$cell = new class {
    use HasHeaders;
};

echo $cell->headers('year total')->getAttribute('headers');
// year total

$cell->headers('year year');
// InvalidArgumentException: Invalid value 'year year' for attribute 'headers'. Expected: 'unique IDs separated by spaces'.
```

[Back to documentation](../README.md#documentation)
