# Upgrade Guide

Each release lists first what every project has to do, then the cases that apply only to some projects. When upgrading
across several releases, apply them in order, oldest first.

## 0.10.0

### Every project (0.10.0)

1. Upgrade PHP to `8.4` or later. A project on PHP `8.3` stays on `0.9.2`.

2. Update the package. `ui-awesome/html-attribute`, `ui-awesome/html-contracts`, `ui-awesome/html-interop` and
   `ui-awesome/html-mixin` are now part of it, so remove them from `composer.json` first:

   ```bash
   composer remove --no-update ui-awesome/html-attribute ui-awesome/html-contracts ui-awesome/html-interop ui-awesome/html-mixin
   composer require ui-awesome/html-core:^0.10
   ```

3. Rename the namespaces in the imports of the project, here in `src` and `tests`. Class names did not change.

   ```bash
   find src tests -name '*.php' -exec perl -pi -e 's/UIAwesome\\Html\\Core\\Element\\Concern\b/uiawesome\\html\\core\\element\\concern/g; s/UIAwesome\\Html\\Core\\(Base|Element|Event|Exception)\b/uiawesome\\html\\core\\\L$1/g; s/UIAwesome\\Html\\Core\b(?!\\Component)/uiawesome\\html\\core/g; s/UIAwesome\\Html\\Attribute\\(Exception|Global|Values)\b/uiawesome\\html\\core\\attribute\\\L$1/g; s/UIAwesome\\Html\\Contracts\\(Attribute|Element|Form)\b/uiawesome\\html\\core\\contracts\\\L$1/g; s/UIAwesome\\Html\\(Attribute|Contracts|Interop|Mixin)\b/uiawesome\\html\\core\\\L$1/g' {} +
   ```

   | Before                                  | After                                       |
   | --------------------------------------- | ------------------------------------------- |
   | `UIAwesome\Html\Core\*`                 | `uiawesome\html\core\*`                     |
   | `UIAwesome\Html\Core\Base\*`            | `uiawesome\html\core\base\*`                |
   | `UIAwesome\Html\Core\Element\*`         | `uiawesome\html\core\element\*`             |
   | `UIAwesome\Html\Core\Element\Concern\*` | `uiawesome\html\core\element\concern\*`     |
   | `UIAwesome\Html\Core\Event\*`           | `uiawesome\html\core\event\*`               |
   | `UIAwesome\Html\Core\Exception\*`       | `uiawesome\html\core\exception\*`           |
   | `UIAwesome\Html\Attribute\*`            | `uiawesome\html\core\attribute\*`           |
   | `UIAwesome\Html\Attribute\Exception\*`  | `uiawesome\html\core\attribute\exception\*` |
   | `UIAwesome\Html\Attribute\Global\*`     | `uiawesome\html\core\attribute\global\*`    |
   | `UIAwesome\Html\Attribute\Values\*`     | `uiawesome\html\core\attribute\values\*`    |
   | `UIAwesome\Html\Contracts\*`            | `uiawesome\html\core\contracts\*`           |
   | `UIAwesome\Html\Contracts\Attribute\*`  | `uiawesome\html\core\contracts\attribute\*` |
   | `UIAwesome\Html\Contracts\Element\*`    | `uiawesome\html\core\contracts\element\*`   |
   | `UIAwesome\Html\Contracts\Form\*`       | `uiawesome\html\core\contracts\form\*`      |
   | `UIAwesome\Html\Interop\*`              | `uiawesome\html\core\interop\*`             |
   | `UIAwesome\Html\Mixin\*`                | `uiawesome\html\core\mixin\*`               |

   A namespace inside the braces of a grouped import is not renamed, as in `UIAwesome\Html\{Core\Html, Interop\Block}`.
   Rename it by hand: `uiawesome\html\core\{Html, interop\Block}`.

4. Apply the HTML Helper guide, releases `0.8.0` and
   [`0.9.0`](https://github.com/ui-awesome/html-helper/blob/main/UPGRADE.md#090).

### Only if the project does one of these (0.10.0)

- **Calls `html()` on an element.** Use `content()`. It renders the markup of an element; trusted markup in a string
  goes in a `uiawesome\html\core\Markup`:

  ```php
  // before
  $div->html($title, '<hr>');

  // after
  $div->content($title, new Markup('<hr>'));
  ```

- **Passes an element to `content()` to show its markup as text.** Pass `$element->render()`.
- **Passes markup to `prefix()` or `suffix()`.** A string is encoded, and so is a `Stringable` that does not implement
  `uiawesome\html\core\contracts\RenderableInterface`. Pass an element or `new Markup('<b>$</b>')`.
- **Passes markup to `Html::element()` or `Html::inline()`.** They encode the content. Pass `encode: false`:

  ```php
  // before
  Html::element(Block::DIV, Html::inline(Inline::SPAN, 'Tea'));

  // after
  Html::element(Block::DIV, Html::inline(Inline::SPAN, 'Tea'), encode: false);
  ```

- **Calls `Html::begin()`, `Html::element()`, `Html::end()` or `Html::inline()` for a void element such as `<img>`, or
  `Html::void()` for any other element.** They throw `InvalidArgumentException`. Use `Html::void()` for void elements
  only; `Html::isVoid()` tells them apart.
- **Uses `Base\BaseHtml`.** Use `uiawesome\html\core\Html`.
- **Passes an array to `tag()`.** Call the setters:

  ```php
  // before
  Div::tag(['class' => 'card', 'id' => ['main']]);

  // after
  Div::tag()->class('card')->id('main');
  ```

- **Overrides `loadDefault()`.** Return the configured tag. `class()` adds to the classes of the parent;
  `class($value, true)` replaces them.

  ```php
  // before
  protected function loadDefault(): array
  {
      return parent::loadDefault() + ['type' => [Type::TEXT]];
  }

  // after
  protected function loadDefault(): static
  {
      return parent::loadDefault()->type(Type::TEXT);
  }
  ```

- **Calls `getTemplate()` on an input.** It returns an empty string until `template()` is called.
- **Uses a theme, a recipe or `config()`.** Name the parts of the theme with the cases of an enum, and pass them to
  `theme()`:

  ```php
  // before
  $alert->config(new Config($theme), new ComponentContext('alert', variant: 'danger'));

  // after
  $theme = Theme::of(AlertVariant::class, static fn(AlertVariant $part): string => "alert alert-{$part->value}");

  $alert->theme($theme, AlertVariant::DANGER);
  ```

  | Before                                                                   | After                                               |
  | ------------------------------------------------------------------------ | --------------------------------------------------- |
  | `Theme\ThemeInterface`                                                   | `uiawesome\theme\Theme::of()`                       |
  | `Config\Recipe`, `Config\Cookbook`, `Config\Call`                        | An attributes array, or `uiawesome\theme\Recipe`    |
  | `Config\Config`, `Config\ConfigApplier`, `Config\ConfigApplierInterface` | `uiawesome\theme\Theme::apply()`                    |
  | `Config\ComponentContext`                                                | An enum case for each part, in the order they apply |
  | `Factory\SimpleFactory`, `Factory\ComponentFactoryInterface`             | `tag()` and the setters                             |
  | `Exception\ConfigException`                                              | `InvalidArgumentException` and `LogicException`     |

- **Reads the attributes of a theme with `getAttributes()`.** It returns only the attributes set on the element. Ask the
  theme with `uiawesome\theme\Theme::attributes()`.
- **Uses one of these enums or cases of `Attribute\Values` or `Mixin\Values`.** They were removed:

  | Before                                                                              | After                                                      |
  | ----------------------------------------------------------------------------------- | ---------------------------------------------------------- |
  | `Aria`, `Autocomplete`, `Data`, `Event`, `Language`, `MetaName`                     | The string, such as `'label'`, `'on'`, `'click'` or `'es'` |
  | `AttributeProperty`                                                                 | `Attribute`, `ElementAttribute` or `GlobalAttribute`       |
  | `AsValue`: `AUDIO`, `DOCUMENT`, `EMBED`, `OBJECT`, `VIDEO`                          | `AsValue::FETCH`, or no preload                            |
  | `Charset`: every case except `UTF_8`                                                | `Charset::UTF_8`, with the document encoded in UTF-8       |
  | `Rel::SHORTCUT`                                                                     | `Rel::ICON`                                                |
  | `Role`: `COMMAND`, `COMPOSITE`, `INPUT`, `LANDMARK`, `RANGE`, `ROLETYPE`, `SECTION` | A concrete role, such as `Role::REGION`                    |
  | `Role`: `SECTIONHEAD`, `SELECT`, `STRUCTURE`, `WIDGET`, `WINDOW`                    | A concrete role, such as `Role::HEADING`                   |
  | `Role`: `ASSOCIATIONLIST`, `ASSOCIATIONLISTITEMKEY`, `ASSOCIATIONLISTITEMVALUE`     | No `role` attribute                                        |

- **Sets an attribute to a value that HTML, ARIA or BCP 47 does not allow**, such as `accesskey('save')`,
  `id('main content')`, `lang('en_US')`, `role('widget')`, `form('my form')` or a repeated ID in `for()`. The setter
  throws `InvalidArgumentException`. The [attributes guide](docs/attributes.md#validation) lists the valid values.
- **Passes an empty string to clear an attribute that needs a value.** Pass `null`. These setters throw
  `InvalidArgumentException`: `as()`, `autocapitalize()`, `autocorrect()`, `charset()`, `contentEditable()`,
  `crossorigin()`, `decoding()`, `dir()`, `draggable()`, `fetchpriority()`, `form()`, `hidden()`, `hreflang()`,
  `httpEquiv()`, `id()`, `imagesizes()`, `imagesrcset()`, `inputMode()`, `itemProp()`, `itemType()`, `name()`,
  `popover()`, `referrerpolicy()`, `role()`, `spellcheck()`, `src()`, `tabIndex()`, `target()`, `translate()` and
  `type()`.
- **Passes `0`, `1` or `'1'` to `hidden()`.** Pass a boolean, or `'until-found'`.
- **Reads or removes a group of attributes**, as in `getAttribute('aria')`. Attributes are stored under their full
  names: use `getAttribute('aria-label')`.
- **Replaces the classes of an element with `attributes(['class' => 'b'])`, `addAttribute('class', 'b')` or
  `prefixAttributes(['class' => 'b'])`.** They add to the classes there. Use `class('b', true)` or
  `prefixClass('b', true)`.
- **Compares rendered HTML in tests.** Update the expected order of attributes passed as a group, such as
  `['data' => ['id' => 1]]`.
- **Declares in a subclass of `BaseInline`, `BaseInput` or `BaseVoid` a method named `autocapitalize()`,
  `autocorrect()`, `autofocus()`, `contentEditable()`, `draggable()`, `inputMode()`, `nonce()`, `popover()`,
  `spellcheck()` or `tabIndex()`.** The base class has it now. Remove yours, or give it the same signature.
- **Implements or type-hints one of these contracts of `UIAwesome\Html\Contracts`.** They were removed:

  | Before                              | After                                                 |
  | ----------------------------------- | ----------------------------------------------------- |
  | `Attribute\AttributesInterface`     | `uiawesome\theme\ThemeableInterface`, or `BaseTag`    |
  | `Attribute\SrcInterface`            | The class, such as `uiawesome\html\embedded\Img`      |
  | `Element\BlockInterface`            | `BaseBlock`                                           |
  | `Element\ClearableContentInterface` | `ContentInterface`, which now has `clearContent()`    |
  | `Element\InlineInterface`           | `ContentInterface`, or `BaseInline`                   |
  | `Element\VoidInterface`             | `BaseVoid`                                            |
  | `Form\ChoiceListInterface`          | The class, such as `uiawesome\html\form\CheckboxList` |

- **Uses the traits `HasContainerCollection` or `HasLabelCollection`.** They were removed; declare their methods in your
  class.

## 0.9.0

### Only if the project does one of these (0.9.0)

- **Configures a tag with an array, in `tag()`, `loadDefault()` or `SimpleFactory::configure()`.** Fix or remove every
  key that is numeric, such as the one of `['class']`, that matches no public method or property of the tag, or that
  names a method which does not return the tag, such as `render`. They throw `ConfigException`.

## 0.7.0

### Only if the project does one of these (0.7.0)

- **Uses `SimpleFactory::$defaults`, `SimpleFactory::getDefaults()` or `SimpleFactory::setDefaults()`.** They were
  removed. Apply a `Config` before the setters that must win over it:

  ```php
  $config = new Config($applicationTheme);

  $button = Button::tag()->config($config, new ComponentContext('button'))->id('save');
  ```

- **Uses `addDefaultProvider()`, `addThemeProvider()`, `apply()` or `getDefaults()` of `BaseTag`, or implements
  `DefaultsProviderInterface` or `ThemeProviderInterface`.** They were removed. Move the defaults of the application to
  a `ThemeInterface`, applied with a `Config`, and the defaults of a class to `loadDefault()`.
- **Catches `Error` or `TypeError` around `SimpleFactory::configure()`.** Catch `ConfigException`; its `getPrevious()`
  returns the original error.

## 0.6.0

### Every project (0.6.0)

1. Upgrade PHP to `8.3` or later, then update the package:

   ```bash
   composer require ui-awesome/html-core:^0.6
   ```

### Only if the project does one of these (0.6.0)

- **Implements `getTag()`.** Change its return type to `BackedEnum`.
- **Calls `begin()` and `end()` on an inline or void element.** Use an element that extends `BaseBlock`.
- **Calls `BaseHtml::element()` for an inline or void tag.** Use `BaseHtml::inline()` or `BaseHtml::void()`.
