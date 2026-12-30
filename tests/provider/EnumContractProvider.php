<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\provider;

use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\values\{
    AsValue,
    Attribute,
    Autocapitalize,
    Autocorrect,
    Blocking,
    Charset,
    ContentEditable,
    Crossorigin,
    Decoding,
    Direction,
    Draggable,
    ElementAttribute,
    Fetchpriority,
    GlobalAttribute,
    Hidden,
    HttpEquiv,
    InputMode,
    Loading,
    Popover,
    PopoverTargetAction,
    Referrerpolicy,
    Rel,
    Role,
    Target,
    Translate,
    Type
};
use uiawesome\html\core\interop\{Block, Inline, Lists, MetadataBlock, MetadataVoid, Root, Table, Voids};

/**
 * Data provider for {@see \uiawesome\html\core\tests\EnumContractTest} test cases.
 *
 * Freezes the public case name and backed value of every enum exposed by the package.
 */
final class EnumContractProvider
{
    /**
     * @return array<string, array{class-string, array<string, string>}>
     */
    public static function contracts(): array
    {
        return [
            'as value' => [AsValue::class, self::asValue()],
            'attribute' => [Attribute::class, self::attribute()],
            'autocapitalize' => [Autocapitalize::class, self::autocapitalize()],
            'autocorrect' => [Autocorrect::class, self::autocorrect()],
            'block' => [Block::class, self::block()],
            'blocking' => [Blocking::class, self::blocking()],
            'charset' => [Charset::class, self::charset()],
            'content editable' => [ContentEditable::class, self::contentEditable()],
            'crossorigin' => [Crossorigin::class, self::crossorigin()],
            'decoding' => [Decoding::class, self::decoding()],
            'direction' => [Direction::class, self::direction()],
            'draggable' => [Draggable::class, self::draggable()],
            'element attribute' => [ElementAttribute::class, self::elementAttribute()],
            'fetchpriority' => [Fetchpriority::class, self::fetchpriority()],
            'global attribute' => [GlobalAttribute::class, self::globalAttribute()],
            'hidden' => [Hidden::class, self::hidden()],
            'http equiv' => [HttpEquiv::class, self::httpEquiv()],
            'inline' => [Inline::class, self::inline()],
            'input mode' => [InputMode::class, self::inputMode()],
            'lists' => [Lists::class, self::lists()],
            'loading' => [Loading::class, self::loading()],
            'message' => [Message::class, self::message()],
            'metadata block' => [MetadataBlock::class, self::metadataBlock()],
            'metadata void' => [MetadataVoid::class, self::metadataVoid()],
            'popover' => [Popover::class, self::popover()],
            'popover target action' => [PopoverTargetAction::class, self::popoverTargetAction()],
            'referrerpolicy' => [Referrerpolicy::class, self::referrerpolicy()],
            'rel' => [Rel::class, self::rel()],
            'role' => [Role::class, self::role()],
            'root' => [Root::class, self::root()],
            'table' => [Table::class, self::table()],
            'target' => [Target::class, self::target()],
            'translate' => [Translate::class, self::translate()],
            'type' => [Type::class, self::type()],
            'voids' => [Voids::class, self::voids()],
        ];
    }

    /**
     * @return array<string, array{class-string, string}>
     */
    public static function invalidValues(): array
    {
        $values = [];

        foreach (self::contracts() as $key => [$enum]) {
            $values[$key] = [$enum, '__not-a-valid-backed-value__'];
        }

        return $values;
    }

    /**
     * @return array<string, array{class-string, string, string}>
     */
    public static function validValues(): array
    {
        $values = [];

        foreach (self::contracts() as [$enum, $cases]) {
            foreach ($cases as $name => $value) {
                $values["{$enum}::{$name}"] = [$enum, $name, $value];
            }
        }

        return $values;
    }

    /**
     * @return array<string, string>
     */
    private static function asValue(): array
    {
        return [
            'AUDIOWORKLET' => 'audioworklet',
            'FETCH' => 'fetch',
            'FONT' => 'font',
            'IMAGE' => 'image',
            'JSON' => 'json',
            'PAINTWORKLET' => 'paintworklet',
            'SCRIPT' => 'script',
            'SERVICEWORKER' => 'serviceworker',
            'SHAREDWORKER' => 'sharedworker',
            'STYLE' => 'style',
            'TEXT' => 'text',
            'TRACK' => 'track',
            'WORKER' => 'worker',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function attribute(): array
    {
        return [
            'ACCEPT' => 'accept',
            'AUTOCOMPLETE' => 'autocomplete',
            'CAPTURE' => 'capture',
            'CHECKED' => 'checked',
            'CONTENT' => 'content',
            'CROSSORIGIN' => 'crossorigin',
            'DIRNAME' => 'dirname',
            'DISABLED' => 'disabled',
            'ELEMENTTIMING' => 'elementtiming',
            'FETCHPRIORITY' => 'fetchpriority',
            'FOR' => 'for',
            'FORM' => 'form',
            'INTEGRITY' => 'integrity',
            'MAX' => 'max',
            'MAXLENGTH' => 'maxlength',
            'MEDIA' => 'media',
            'MIN' => 'min',
            'MINLENGTH' => 'minlength',
            'MULTIPLE' => 'multiple',
            'PATTERN' => 'pattern',
            'PLACEHOLDER' => 'placeholder',
            'READONLY' => 'readonly',
            'REFERRERPOLICY' => 'referrerpolicy',
            'REL' => 'rel',
            'REQUIRED' => 'required',
            'SIZE' => 'size',
            'SRC' => 'src',
            'STEP' => 'step',
            'TARGET' => 'target',
            'TYPE' => 'type',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function autocapitalize(): array
    {
        return [
            'CHARACTERS' => 'characters',
            'NONE' => 'none',
            'OFF' => 'off',
            'ON' => 'on',
            'SENTENCES' => 'sentences',
            'WORDS' => 'words',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function autocorrect(): array
    {
        return [
            'OFF' => 'off',
            'ON' => 'on',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function block(): array
    {
        return [
            'ADDRESS' => 'address',
            'ARTICLE' => 'article',
            'ASIDE' => 'aside',
            'AUDIO' => 'audio',
            'BLOCKQUOTE' => 'blockquote',
            'CANVAS' => 'canvas',
            'DEL' => 'del',
            'DETAILS' => 'details',
            'DIALOG' => 'dialog',
            'DIV' => 'div',
            'FIELDSET' => 'fieldset',
            'FIGCAPTION' => 'figcaption',
            'FIGURE' => 'figure',
            'FOOTER' => 'footer',
            'FORM' => 'form',
            'H1' => 'h1',
            'H2' => 'h2',
            'H3' => 'h3',
            'H4' => 'h4',
            'H5' => 'h5',
            'H6' => 'h6',
            'HEADER' => 'header',
            'HGROUP' => 'hgroup',
            'IFRAME' => 'iframe',
            'INS' => 'ins',
            'LEGEND' => 'legend',
            'MAIN' => 'main',
            'MENU' => 'menu',
            'NAV' => 'nav',
            'OBJECT' => 'object',
            'P' => 'p',
            'PRE' => 'pre',
            'SEARCH' => 'search',
            'SECTION' => 'section',
            'SELECT' => 'select',
            'SUMMARY' => 'summary',
            'TEXT_AREA' => 'textarea',
            'VIDEO' => 'video',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function blocking(): array
    {
        return [
            'RENDER' => 'render',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function charset(): array
    {
        return [
            'UTF_8' => 'utf-8',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function contentEditable(): array
    {
        return [
            'FALSE' => 'false',
            'PLAINTEXT_ONLY' => 'plaintext-only',
            'TRUE' => 'true',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function crossorigin(): array
    {
        return [
            'ANONYMOUS' => 'anonymous',
            'USE_CREDENTIALS' => 'use-credentials',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function decoding(): array
    {
        return [
            'ASYNC' => 'async',
            'AUTO' => 'auto',
            'SYNC' => 'sync',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function direction(): array
    {
        return [
            'AUTO' => 'auto',
            'LTR' => 'ltr',
            'RTL' => 'rtl',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function draggable(): array
    {
        return [
            'FALSE' => 'false',
            'TRUE' => 'true',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function elementAttribute(): array
    {
        return [
            'ALT' => 'alt',
            'AS' => 'as',
            'AUTOPLAY' => 'autoplay',
            'BLOCKING' => 'blocking',
            'CHARSET' => 'charset',
            'CLOSEDBY' => 'closedby',
            'CONTROLS' => 'controls',
            'CONTROLSLIST' => 'controlslist',
            'DECODING' => 'decoding',
            'DEFAULT' => 'default',
            'DISABLEREMOTEPLAYBACK' => 'disableremoteplayback',
            'DOWNLOAD' => 'download',
            'HEIGHT' => 'height',
            'HREF' => 'href',
            'HREFLANG' => 'hreflang',
            'HTTP_EQUIV' => 'http-equiv',
            'IMAGESIZES' => 'imagesizes',
            'IMAGESRCSET' => 'imagesrcset',
            'KIND' => 'kind',
            'LABEL' => 'label',
            'LIST' => 'list',
            'LOADING' => 'loading',
            'LOOP' => 'loop',
            'MUTED' => 'muted',
            'NAME' => 'name',
            'OPEN' => 'open',
            'PING' => 'ping',
            'POPOVERTARGET' => 'popovertarget',
            'POPOVERTARGETACTION' => 'popovertargetaction',
            'PRELOAD' => 'preload',
            'SELECTED' => 'selected',
            'SIZES' => 'sizes',
            'SRCLANG' => 'srclang',
            'SRCSET' => 'srcset',
            'USEMAP' => 'usemap',
            'VALUE' => 'value',
            'WIDTH' => 'width',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function fetchpriority(): array
    {
        return [
            'AUTO' => 'auto',
            'HIGH' => 'high',
            'LOW' => 'low',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function globalAttribute(): array
    {
        return [
            'ACCESSKEY' => 'accesskey',
            'ANCHOR' => 'anchor',
            'AUTOCAPITALIZE' => 'autocapitalize',
            'AUTOCORRECT' => 'autocorrect',
            'AUTOFOCUS' => 'autofocus',
            'CLASS_CSS' => 'class',
            'CONTENTEDITABLE' => 'contenteditable',
            'DATA' => 'data',
            'DIR' => 'dir',
            'DRAGGABLE' => 'draggable',
            'ENTERKEYHINT' => 'enterkeyhint',
            'EXPORTPARTS' => 'exportparts',
            'HIDDEN' => 'hidden',
            'ID' => 'id',
            'INERT' => 'inert',
            'INPUTMODE' => 'inputmode',
            'IS' => 'is',
            'ITEMID' => 'itemid',
            'ITEMPROP' => 'itemprop',
            'ITEMREF' => 'itemref',
            'ITEMSCOPE' => 'itemscope',
            'ITEMTYPE' => 'itemtype',
            'LANG' => 'lang',
            'NONCE' => 'nonce',
            'PART' => 'part',
            'POPOVER' => 'popover',
            'ROLE' => 'role',
            'SLOT' => 'slot',
            'SPELLCHECK' => 'spellcheck',
            'STYLE' => 'style',
            'TABINDEX' => 'tabindex',
            'TITLE' => 'title',
            'TRANSLATE' => 'translate',
            'VIRTUALKEYBOARDPOLICY' => 'virtualkeyboardpolicy',
            'WRITINGSUGGESTIONS' => 'writingsuggestions',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function hidden(): array
    {
        return [
            'HIDDEN' => 'hidden',
            'UNTIL_FOUND' => 'until-found',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function httpEquiv(): array
    {
        return [
            'CONTENT_SECURITY_POLICY' => 'content-security-policy',
            'CONTENT_TYPE' => 'content-type',
            'DEFAULT_STYLE' => 'default-style',
            'REFRESH' => 'refresh',
            'X_UA_COMPATIBLE' => 'x-ua-compatible',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function inline(): array
    {
        return [
            'A' => 'a',
            'ABBR' => 'abbr',
            'B' => 'b',
            'BDI' => 'bdi',
            'BDO' => 'bdo',
            'BUTTON' => 'button',
            'CITE' => 'cite',
            'CODE' => 'code',
            'DATA' => 'data',
            'DFN' => 'dfn',
            'EM' => 'em',
            'I' => 'i',
            'KBD' => 'kbd',
            'LABEL' => 'label',
            'MAP' => 'map',
            'MARK' => 'mark',
            'METER' => 'meter',
            'OUTPUT' => 'output',
            'PICTURE' => 'picture',
            'PROGRESS' => 'progress',
            'Q' => 'q',
            'RP' => 'rp',
            'RT' => 'rt',
            'RUBY' => 'ruby',
            'S' => 's',
            'SAMP' => 'samp',
            'SMALL' => 'small',
            'SPAN' => 'span',
            'STRONG' => 'strong',
            'SUB' => 'sub',
            'SUP' => 'sup',
            'TIME' => 'time',
            'U' => 'u',
            'VAR' => 'var',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function inputMode(): array
    {
        return [
            'DECIMAL' => 'decimal',
            'EMAIL' => 'email',
            'NONE' => 'none',
            'NUMERIC' => 'numeric',
            'SEARCH' => 'search',
            'TEL' => 'tel',
            'TEXT' => 'text',
            'URL' => 'url',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function lists(): array
    {
        return [
            'DD' => 'dd',
            'DL' => 'dl',
            'DT' => 'dt',
            'LI' => 'li',
            'OL' => 'ol',
            'UL' => 'ul',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function loading(): array
    {
        return [
            'EAGER' => 'eager',
            'LAZY' => 'lazy',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function message(): array
    {
        return [
            'ATTRIBUTE_INVALID_VALUE' => "Invalid value '%s' for attribute '%s'. Expected: '%s'.",
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function metadataBlock(): array
    {
        return [
            'NOSCRIPT' => 'noscript',
            'SCRIPT' => 'script',
            'STYLE' => 'style',
            'TEMPLATE' => 'template',
            'TITLE' => 'title',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function metadataVoid(): array
    {
        return [
            'BASE' => 'base',
            'LINK' => 'link',
            'META' => 'meta',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function popover(): array
    {
        return [
            'AUTO' => 'auto',
            'HINT' => 'hint',
            'MANUAL' => 'manual',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function popoverTargetAction(): array
    {
        return [
            'HIDE' => 'hide',
            'SHOW' => 'show',
            'TOGGLE' => 'toggle',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function referrerpolicy(): array
    {
        return [
            'NO_REFERRER' => 'no-referrer',
            'NO_REFERRER_WHEN_DOWNGRADE' => 'no-referrer-when-downgrade',
            'ORIGIN' => 'origin',
            'ORIGIN_WHEN_CROSS_ORIGIN' => 'origin-when-cross-origin',
            'SAME_ORIGIN' => 'same-origin',
            'STRICT_ORIGIN' => 'strict-origin',
            'STRICT_ORIGIN_WHEN_CROSS_ORIGIN' => 'strict-origin-when-cross-origin',
            'UNSAFE_URL' => 'unsafe-url',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function rel(): array
    {
        return [
            'ALTERNATE' => 'alternate',
            'APPLE_TOUCH_ICON' => 'apple-touch-icon',
            'APPLE_TOUCH_STARTUP_IMAGE' => 'apple-touch-startup-image',
            'AUTHOR' => 'author',
            'BOOKMARK' => 'bookmark',
            'CANONICAL' => 'canonical',
            'COMPRESSION_DICTIONARY' => 'compression-dictionary',
            'DNS_PREFETCH' => 'dns-prefetch',
            'EXPECT' => 'expect',
            'EXTERNAL' => 'external',
            'HELP' => 'help',
            'ICON' => 'icon',
            'LICENSE' => 'license',
            'MANIFEST' => 'manifest',
            'ME' => 'me',
            'MODULEPRELOAD' => 'modulepreload',
            'NEXT' => 'next',
            'NOFOLLOW' => 'nofollow',
            'NOOPENER' => 'noopener',
            'NOREFERRER' => 'noreferrer',
            'OPENER' => 'opener',
            'PINGBACK' => 'pingback',
            'PRECONNECT' => 'preconnect',
            'PREFETCH' => 'prefetch',
            'PRELOAD' => 'preload',
            'PRERENDER' => 'prerender',
            'PREV' => 'prev',
            'PRIVACY_POLICY' => 'privacy-policy',
            'SEARCH' => 'search',
            'STYLESHEET' => 'stylesheet',
            'TAG' => 'tag',
            'TERMS_OF_SERVICE' => 'terms-of-service',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function role(): array
    {
        return [
            'ALERT' => 'alert',
            'ALERT_DIALOG' => 'alertdialog',
            'APPLICATION' => 'application',
            'ARTICLE' => 'article',
            'BANNER' => 'banner',
            'BLOCKQUOTE' => 'blockquote',
            'BUTTON' => 'button',
            'CAPTION' => 'caption',
            'CELL' => 'cell',
            'CHECKBOX' => 'checkbox',
            'CODE' => 'code',
            'COLUMN_HEADER' => 'columnheader',
            'COMBOBOX' => 'combobox',
            'COMMENT' => 'comment',
            'COMPLEMENTARY' => 'complementary',
            'CONTENTINFO' => 'contentinfo',
            'DEFINITION' => 'definition',
            'DELETION' => 'deletion',
            'DIALOG' => 'dialog',
            'DIRECTORY' => 'directory',
            'DOCUMENT' => 'document',
            'EMPHASIS' => 'emphasis',
            'FEED' => 'feed',
            'FIGURE' => 'figure',
            'FORM' => 'form',
            'GENERIC' => 'generic',
            'GRID' => 'grid',
            'GRIDCELL' => 'gridcell',
            'GROUP' => 'group',
            'HEADING' => 'heading',
            'IMG' => 'img',
            'INSERTION' => 'insertion',
            'LINK' => 'link',
            'LIST' => 'list',
            'LISTBOX' => 'listbox',
            'LISTITEM' => 'listitem',
            'LOG' => 'log',
            'MAIN' => 'main',
            'MARK' => 'mark',
            'MARQUEE' => 'marquee',
            'MATH' => 'math',
            'MENU' => 'menu',
            'MENUBAR' => 'menubar',
            'MENUITEM' => 'menuitem',
            'MENUITEM_CHECKBOX' => 'menuitemcheckbox',
            'MENUITEM_RADIO' => 'menuitemradio',
            'METER' => 'meter',
            'NAVIGATION' => 'navigation',
            'NONE' => 'none',
            'NOTE' => 'note',
            'OPTION' => 'option',
            'PARAGRAPH' => 'paragraph',
            'PRESENTATION' => 'presentation',
            'PROGRESSBAR' => 'progressbar',
            'RADIO' => 'radio',
            'RADIOGROUP' => 'radiogroup',
            'REGION' => 'region',
            'ROW' => 'row',
            'ROWGROUP' => 'rowgroup',
            'ROWHEADER' => 'rowheader',
            'SCROLLBAR' => 'scrollbar',
            'SEARCH' => 'search',
            'SEARCHBOX' => 'searchbox',
            'SEPARATOR' => 'separator',
            'SLIDER' => 'slider',
            'SPINBUTTON' => 'spinbutton',
            'STATUS' => 'status',
            'STRONG' => 'strong',
            'SUBSCRIPT' => 'subscript',
            'SUGGESTION' => 'suggestion',
            'SUPERSCRIPT' => 'superscript',
            'SWITCH' => 'switch',
            'TAB' => 'tab',
            'TABLE' => 'table',
            'TABLIST' => 'tablist',
            'TABPANEL' => 'tabpanel',
            'TERM' => 'term',
            'TEXTBOX' => 'textbox',
            'TIME' => 'time',
            'TIMER' => 'timer',
            'TOOLBAR' => 'toolbar',
            'TOOLTIP' => 'tooltip',
            'TREE' => 'tree',
            'TREEGRID' => 'treegrid',
            'TREEITEM' => 'treeitem',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function root(): array
    {
        return [
            'BODY' => 'body',
            'HEAD' => 'head',
            'HTML' => 'html',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function table(): array
    {
        return [
            'CAPTION' => 'caption',
            'COLGROUP' => 'colgroup',
            'TABLE' => 'table',
            'TBODY' => 'tbody',
            'TD' => 'td',
            'TFOOT' => 'tfoot',
            'TH' => 'th',
            'THEAD' => 'thead',
            'TR' => 'tr',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function target(): array
    {
        return [
            'BLANK' => '_blank',
            'PARENT' => '_parent',
            'SELF' => '_self',
            'TOP' => '_top',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function translate(): array
    {
        return [
            'NO' => 'no',
            'YES' => 'yes',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function type(): array
    {
        return [
            'BUTTON' => 'button',
            'CHECKBOX' => 'checkbox',
            'COLOR' => 'color',
            'DATE' => 'date',
            'DATETIME_LOCAL' => 'datetime-local',
            'EMAIL' => 'email',
            'FILE' => 'file',
            'HIDDEN' => 'hidden',
            'IMAGE' => 'image',
            'MONTH' => 'month',
            'NUMBER' => 'number',
            'PASSWORD' => 'password',
            'RADIO' => 'radio',
            'RANGE' => 'range',
            'RESET' => 'reset',
            'SEARCH' => 'search',
            'SUBMIT' => 'submit',
            'TEL' => 'tel',
            'TEXT' => 'text',
            'TIME' => 'time',
            'URL' => 'url',
            'WEEK' => 'week',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function voids(): array
    {
        return [
            'AREA' => 'area',
            'BR' => 'br',
            'COL' => 'col',
            'EMBED' => 'embed',
            'HR' => 'hr',
            'IMG' => 'img',
            'INPUT' => 'input',
            'PARAM' => 'param',
            'SOURCE' => 'source',
            'TRACK' => 'track',
            'WBR' => 'wbr',
        ];
    }
}
