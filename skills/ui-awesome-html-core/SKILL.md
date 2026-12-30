---
name: ui-awesome-html-core
description: Use when rendering HTML elements, building custom ones on the base elements of ui-awesome/html-core, composing its attribute and content traits, or choosing its tag-name and attribute-value enums. Not for writing themes, sanitizing untrusted HTML, or building Yii widgets, models or asset bundles.
license: BSD-3-Clause
---

# Work with HTML elements, attributes and tag names

## Resolve the actual package

Inspect the installed package path, reference and PHP constraint before choosing an API. This checkout currently
requires PHP ^8.4. Compare Composer installed metadata, the lockfile and actual source; modified/path repositories may
differ from a published revision. A skill installation does not install runtime dependencies.

Start with `src/Html.php` and `src/base/BaseTag.php` for elements, `src/attribute/` for attribute setters, `src/mixin/`
for stored state and `src/interop/` for tag names. Read only the related source, tests and guide needed for the task.
Guides may be excluded from Composer archives: use the installed source or matching-revision repository documentation,
not an assumed latest API. Do not use this package as a substitute for unrelated Yii widgets, database models or
frontend asset management.

## Package-specific workflow

- Use `Html` for lower-level rendering and inspect encoding flags explicitly; low-level helpers do not share every
  default of fluent element `content()`.

- For custom elements choose `BaseBlock`, `BaseInline`, `BaseInput` or `BaseVoid` according to the actual rendering
  contract; all of them have every setter of a global attribute. For a vocabulary that is not HTML, extend
  `BaseContainer`, which has `begin()`, `end()` and only the attributes that HTML and SVG share. `BaseTag::tag()`
  applies defaults and `render()` owns lifecycle behavior.

- Theme an element with `$tag->theme($theme, ...$parts)`, at any place of the chain: it applies when the tag renders.
  Class-level defaults come first, then the theme, then what the caller sets. The theme itself comes from
  `ui-awesome/theme`, which has its own skill.

- Render void elements with `Html::void()` and check a tag of unknown kind with `Html::isVoid()`.

- Override `loadDefault(): static` for class-level defaults, starting from `parent::loadDefault()`. Keep `render()`
  lifecycle overrides in the `HasBeforeRun` and `HasAfterRun` hooks; `render()` itself is final.

### Attributes

- `BaseTag` has `mixin\HasAttributes`; compose the attribute traits with it. Classes accumulate, in `class()` and in
  `attributes()`, unless `$override` of `class()` is `true`. The other setters replace the value of their attribute.
  `null` removes it. An empty string renders nothing, except in the few attributes where it has a meaning, such as
  `lang=""` or `value=""`, and throws where a value is required, as in `id()`, `name()`, `dir()` or `crossorigin()`.
  Pass `true` for an attribute without a value.

- `ariaAttributes()`, `dataAttributes()` and `events()` update the supplied keys and keep the others.

- An attribute has one key, its full name: `attributes(['aria' => ['label' => 'Close']])` and
  `addAriaAttribute('label', 'Close')` set `aria-label`, and the last value wins. Read and remove it by that name.

- Use `HasControlName` for a form control and `HasName` for any other element: HTML forbids the control name `isindex`.

- Setters throw `InvalidArgumentException` for a value outside the keywords or the grammar of its specification
  (`src/attribute/validation/Syntax.php`). Setters without a check, such as `media()`, `style()` or `value()`, accept
  any value, and so do `addAttribute()` and `attributes()`.

- For open values such as `rel()`, `role()` and `target()`, the enums of `attribute\values` hold only common values:
  pass any other valid value, or several `rel()` and `role()` tokens separated by spaces, as a string.

- In a custom setter, call `AttributeValidator::integer()`, `keyword()`, `keywords()`, `number()`, `syntax()` or
  `uniqueTokens()` instead of a new regular expression.

### Content and collections

- `content()`, `prefix()` and `suffix()` encode a string and render an element or a `Markup` as markup. `content()`
  appends; `clearContent()` empties the content and keeps the other state. Use `Html::content()` for the same rule in
  your own class.

- `attributes()` merges into the stored attributes; `replaceAttributes()` discards the keys that are not supplied.

- Outside the element bases, prefix, suffix and template are stored state: the class renders them. A component with
  inner elements uses `mixin\HasParts` and `attributesOf()`.

### Tag names

- Each tag belongs to one enum of `interop`. The void tags are split: `base`, `link` and `meta` are in `MetadataVoid`,
  and the others in `Voids`. `Html::isVoid()` covers both.

- `tryFrom()` is exact: `Block::tryFrom('DIV')` returns `null`. A `null` means that the enum has no such case, not that
  the tag is invalid: `option`, `optgroup`, `datalist`, `slot`, `svg` and `math` have none. Type a parameter that
  accepts any tag as `BackedEnum`.

## Intended contracts that look like bugs

Do not "fix" these; they are documented behavior covered by tests.

- `Html::begin()`, `element()`, `end()` and `inline()` throw `InvalidArgumentException` for a void element, also without
  content and for a custom enum with the same tag name. `Html::void()` throws it for every other element.
- `tag()` throws `ArgumentCountError` when it receives arguments, which PHP would otherwise ignore.
- `BaseBlock::end()` is static and closes the most recent `begin()` in the current Fiber or main context. The top of the
  stack must be the same class; an empty stack throws `LogicException` and a class mismatch throws `RuntimeException`
  without popping the stack. Begin/end state does not leak across clones or Fibers.
- `beforeRun()` returning `false` makes `render()` return an empty string instead of throwing.
- `BaseContainer` and `BaseInline` implement `ContentInterface`; clearing content returns a new instance and leaves the
  original unchanged.
- `content()` encodes every string once, so an existing entity is encoded again (`&amp;` becomes `&amp;amp;`) and quotes
  are not encoded.
- `Markup` and `template()` neither encode nor sanitize. Purify markup that comes from users before passing it, for
  example with `ui-awesome/html-purifier`.
- `getAttributes()` of a tag with a theme has only the attributes of the caller.
- `Block::TEXT_AREA` is the only case whose name is not its tag name in uppercase; its value is `textarea`.

Themes belong to `ui-awesome/theme`. Assert exception types rather than the exact `exception\Message` wording.

## Verify the result

Execute focused examples against the inspected package and its actual dependencies. Assert normal, boundary and negative
cases with explicit failures; do not rely on disabled PHP assertions. Preserve supported PHP versions and report missing
runtime/tooling rather than changing constraints to manufacture a pass. Distinguish syntax, behavior, native skill
activation, browser integration and published distribution. Do not install dependencies or modify unrelated files
without an authorized task. Use the public AI assistance guide for example prompts; maintainer evidence stays private.
