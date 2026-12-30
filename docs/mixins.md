# Mixins

The traits of `uiawesome\html\core\mixin` store the state of an element: attributes, content, template, prefix and
suffix. Every method that changes something returns a new instance.

The element bases use them. A class that is not an element can use them too, and then it renders the stored state
itself.

| Trait                                        | State                                                    |
| -------------------------------------------- | -------------------------------------------------------- |
| `HasAttributes`                              | HTML attributes                                          |
| `HasContent`                                 | Text and markup inside the element                       |
| `HasParts`                                   | Attributes of the inner elements that a theme styles     |
| `HasTemplate`                                | Template string, which the class interprets              |
| `HasPrefixCollection`, `HasSuffixCollection` | Content, tag and attributes before and after the element |

## Attributes

`attributes()` updates the keys that it receives, and `replaceAttributes()` discards the others. Classes accumulate, any
other value replaces the one there, and `null` removes a key.

```php
<?php

declare(strict_types=1);

namespace App;

use uiawesome\html\core\mixin\HasAttributes;

final class Panel
{
    use HasAttributes;
}

$panel = new Panel()
    ->addAttribute('id', 'my-panel')
    ->attributes(['class' => 'container', 'role' => 'main'])
    ->attributes(['aria-label' => 'Close'])
    ->removeAttribute('role');

echo json_encode($panel->getAttributes());
// {"id":"my-panel","class":"container","aria-label":"Close"}

echo json_encode($panel->replaceAttributes(['id' => 'other'])->getAttributes());
// {"id":"other"}
```

`addAttribute()` and `attributes()` do not validate. The [attribute setters](attributes.md) do.

## Content

`content()` appends its values: a string is text, which is encoded, and an element or a `Markup` renders its own markup.
`clearContent()` empties the content.

```php
<?php

declare(strict_types=1);

namespace App;

use uiawesome\html\core\Markup;
use uiawesome\html\core\mixin\HasContent;

enum Message: string
{
    case GUIDANCE = 'Capture <events> & inspect them.';
}

final class Note
{
    use HasContent;
}

echo new Note()->content(Message::GUIDANCE)->getContent();
// Capture &lt;events&gt; &amp; inspect them.

echo new Note()->content(new Markup('<strong>Saved</strong>'), ' & ready')->getContent();
// <strong>Saved</strong> &amp; ready
```

- `content()` encodes once: an existing entity is encoded again, so `&amp;` becomes `&amp;amp;`. Quotes are not encoded.
- `prefix()` and `suffix()` follow the same rule. In a class of your own, `Html::content($value)` gives the markup of a
  value.
- `Markup` and `template()` encode nothing. Purify markup that comes from users first, for example with
  [`ui-awesome/html-purifier`](https://github.com/ui-awesome/html-purifier).

## Tags of the prefix and the suffix

`prefixTag()` and `suffixTag()` accept a backed enum, or `false` for no tag. `BaseInline` renders the prefix and the
suffix, and `BaseInput` has `buildElement()` to do it. In another class, use the renderer:

```php
<?php

declare(strict_types=1);

namespace App;

use BackedEnum;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\Inline;
use uiawesome\html\core\mixin\{HasContent, HasPrefixCollection, HasTemplate};

final class Price
{
    use HasContent;
    use HasPrefixCollection;
    use HasTemplate;

    public function render(): string
    {
        $tag = $this->getPrefixTag();
        $prefix = $tag instanceof BackedEnum
            ? Html::inline($tag, $this->getPrefix(), $this->getPrefixAttributes(), encode: false)
            : $this->getPrefix();

        return strtr($this->getTemplate(), ['{prefix}' => $prefix, '{content}' => $this->getContent()]);
    }
}

echo new Price()
    ->content('9.99')
    ->prefix('EUR')
    ->prefixTag(Inline::ABBR)
    ->prefixAttributes(['title' => 'Euro'])
    ->template('<p>{prefix} {content}</p>')
    ->render();
// <p><abbr title="Euro">EUR</abbr> 9.99</p>
```

[Back to documentation](../README.md#documentation)
