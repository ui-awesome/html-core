<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\validation;

/**
 * Represents the grammars that specifications define for attribute values without a closed list of keywords.
 *
 * Each case is backed by the regular expression of a complete value. The grammar of a list matches an empty string where
 * the specification accepts a list without tokens.
 *
 * {@see AttributeValidator} to validate an attribute value.
 */
enum Syntax: string
{
    /**
     * End of a token: ASCII whitespace or the end of the value.
     */
    private const string END = '(?:' . self::SPACE . '++|$)';

    /**
     * Name of a navigable, which cannot have both a tab or newline and a less-than sign.
     */
    private const string NAVIGABLE = '(?!_)(?:[^\t\n\r]+|[^<]+)';

    /**
     * Any character except ASCII whitespace.
     */
    private const string NON_SPACE = '[^\t\n\f\r ]';

    /**
     * ASCII whitespace.
     */
    private const string SPACE = '[\t\n\f\r ]';

    /**
     * Absolute URL, checked up to its scheme.
     */
    private const string URL = '[a-zA-Z][a-zA-Z0-9+.-]*:' . self::NON_SPACE . '+';

    /**
     * `accesskey`: unique tokens of exactly one code point.
     *
     * @see https://html.spec.whatwg.org/multipage/interaction.html#the-accesskey-attribute
     */
    case ACCESS_KEYS = '/^' . self::SPACE . '*+(?:' . self::NON_SPACE . self::END . ')*+$/Du';

    /**
     * `name` of a form control: at least one character, and not `isindex`, which old browsers submit without its name.
     *
     * @see https://html.spec.whatwg.org/multipage/form-control-infrastructure.html#attr-fe-name
     */
    case CONTROL_NAME = '/^(?!isindex$)./Ds';

    /**
     * `id`: at least one character and no ASCII whitespace.
     *
     * @see https://html.spec.whatwg.org/multipage/dom.html#global-attributes
     */
    case ID = '/^' . self::NON_SPACE . '+$/D';

    /**
     * `tabindex` and the `value` of a list item: ASCII digits with an optional leading hyphen-minus.
     *
     * @see https://html.spec.whatwg.org/multipage/common-microsyntaxes.html#valid-integer
     */
    case INTEGER = '/^-?[0-9]+$/D';

    /**
     * `integrity`: SHA-256, SHA-384 or SHA-512 digests in base64, which can end with options. It can have none.
     *
     * @see https://www.w3.org/TR/sri/#the-integrity-attribute
     */
    case INTEGRITY_METADATA = '/^[\t ]*+(?:sha(?:256|384|512)-[a-z0-9+\/_-]+={0,2}(?:\?[\x21-\x7E]*)?(?:[\t ]++|$))*+$/Di';

    /**
     * `itemprop`: unique tokens that are absolute URLs or names without a full stop or colon.
     *
     * @see https://html.spec.whatwg.org/multipage/microdata.html#names:-the-itemprop-attribute
     */
    case ITEM_PROPERTIES = '/^' . self::SPACE . '*+(?:(?:[^\t\n\f\r .:]+|' . self::URL . ')' . self::END . ')++$/D';

    /**
     * `itemtype`: unique absolute URLs.
     *
     * @see https://html.spec.whatwg.org/multipage/microdata.html#attr-itemtype
     */
    case ITEM_TYPES = '/^' . self::SPACE . '*+(?:' . self::URL . self::END . ')++$/D';

    /**
     * `lang` and `hreflang`: BCP 47 language tag, compared case-insensitively.
     *
     * Follows the RFC 5646 grammar, including grandfathered tags, and rejects repeated variants and extensions. The
     * primary subtag has two or three letters because the IANA registry has no longer one. Subtags are not looked up in
     * the registry.
     *
     * @see https://www.rfc-editor.org/rfc/rfc5646.html#section-2.1
     */
    case LANGUAGE_TAG = <<<'REGEX'
        /^(?:
            [a-z]{2,3}(?:-[a-z]{3}){0,3}                                    # language and extended language
            (?:-[a-z]{4})?                                                  # script
            (?:-(?:[a-z]{2}|\d{3}))?                                        # region
            (?:-([a-z\d]{5,8}|\d[a-z\d]{3})(?!(?:-[a-z\d]{4,8})*-\1\b))*    # variants, each one once
            (?:-([a-wyz\d])(?!(?:-(?:[a-z\d]{2,8}|[a-wyz\d]))*-\2\b)        # extensions, each singleton once
                (?:-[a-z\d]{2,8})+
            )*
            (?:-x(?:-[a-z\d]{1,8})++)?                                      # private use
            |x(?:-[a-z\d]{1,8})++
            |i-(?:ami|bnn|default|enochian|hak|klingon|lux|mingo|navajo|pwn|tao|tay|tsu)
            |en-gb-oed|sgn-(?:be-fr|be-nl|ch-de)
        )$/Dix
        REGEX;

    /**
     * `rel`: unique link types, compared case-insensitively.
     *
     * Accepts registered extensions without listing them. A keyword with a colon must be an absolute URL, `shortcut` is
     * valid only as `shortcut icon`, and a comma is rejected because no registered keyword has one.
     *
     * @see https://html.spec.whatwg.org/multipage/links.html#linkTypes
     */
    case LINK_TYPES = '/^(?:shortcut icon|' . self::SPACE . '*+(?:(?!shortcut' . self::END . ')(?:[^\t\n\f\r ,:]+|'
        . self::URL . ')' . self::END . ')*+)$/Di';

    /**
     * `name` of an `iframe`: name that does not start with an underscore.
     *
     * @see https://html.spec.whatwg.org/multipage/document-sequences.html#valid-navigable-target-name
     */
    case NAVIGABLE_NAME = '/^' . self::NAVIGABLE . '$/D';

    /**
     * `target`: {@see Syntax::NAVIGABLE_NAME} or one of the four keywords.
     *
     * @see https://html.spec.whatwg.org/multipage/document-sequences.html#valid-navigable-target-name-or-keyword
     */
    case NAVIGABLE_TARGET = '/^(?:_(?:blank|parent|self|top)|' . self::NAVIGABLE . ')$/Di';

    /**
     * URLs and other values that are never blank: at least one character that is not ASCII whitespace.
     *
     * @see https://html.spec.whatwg.org/multipage/urls-and-fetching.html#valid-non-empty-url-potentially-surrounded-by-spaces
     */
    case NON_BLANK = '/' . self::NON_SPACE . '/';

    /**
     * `name` of any other element, and `dirname`: at least one character, which can be whitespace.
     *
     * @see https://html.spec.whatwg.org/multipage/forms.html#attr-form-name
     */
    case NON_EMPTY = '/./s';

    /**
     * Valid floating-point number: ASCII digits with an optional leading hyphen-minus, fraction and exponent.
     *
     * @see https://html.spec.whatwg.org/multipage/common-microsyntaxes.html#valid-floating-point-number
     */
    case NUMBER = '/^-?(?:[0-9]+(?:\.[0-9]+)?|\.[0-9]+)(?:[eE][+-]?[0-9]+)?$/D';

    /**
     * `role`: lowercase names of concrete roles, in order of preference.
     *
     * Accepts roles of any ARIA module without listing them and rejects the abstract roles.
     *
     * @see https://www.w3.org/TR/role-attribute/#s_role_module_attributes
     * @see https://www.w3.org/TR/wai-aria-1.2/#abstract_roles
     * @see https://www.w3.org/TR/html-aria/#case-sensitivity
     */
    case ROLES = '/^' . self::SPACE . '*+(?:(?!(?:command|composite|input|landmark|range|roletype|section|sectionhead'
        . '|select|structure|widget|window)' . self::END . ')[a-z]+(?:-[a-z]+)*' . self::END . ')++$/D';

    /**
     * `for` and `itemref`: unique IDs, which can have any character except ASCII whitespace.
     *
     * @see https://html.spec.whatwg.org/multipage/common-microsyntaxes.html#space-separated-tokens
     */
    case UNIQUE_IDS = '/^' . self::SPACE . '*+(?:' . self::NON_SPACE . '++' . self::END . ')*+$/D';

    /**
     * Returns the description of a valid value for error messages.
     *
     * @return string Description of the values that match the grammar.
     */
    public function expected(): string
    {
        return match ($this) {
            self::ACCESS_KEYS => 'unique single characters separated by spaces',
            self::CONTROL_NAME => 'non-empty text other than "isindex"',
            self::ID => 'text without whitespace',
            self::INTEGER => 'integer',
            self::INTEGRITY_METADATA => 'sha256, sha384 or sha512 digests in base64 separated by spaces',
            self::ITEM_PROPERTIES => 'unique absolute URLs or names without "." and ":" separated by spaces',
            self::ITEM_TYPES => 'unique absolute URLs separated by spaces',
            self::LANGUAGE_TAG => 'BCP 47 language tag',
            self::LINK_TYPES => 'unique link types separated by spaces',
            self::NAVIGABLE_NAME => 'name that does not start with "_"',
            self::NAVIGABLE_TARGET => 'name that does not start with "_", or _blank, _parent, _self or _top',
            self::NON_BLANK => 'text that is not blank',
            self::NON_EMPTY => 'non-empty text',
            self::NUMBER => 'floating-point number',
            self::ROLES => 'lowercase names of concrete ARIA roles separated by spaces',
            self::UNIQUE_IDS => 'unique IDs separated by spaces',
        };
    }
}
