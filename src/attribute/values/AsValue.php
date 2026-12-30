<?php

declare(strict_types=1);

namespace uiawesome\html\core\attribute\values;

/**
 * Represents the preload destinations for the HTML `as` attribute.
 *
 * Use `FETCH`, `FONT`, `IMAGE`, `SCRIPT`, `STYLE` and `TRACK` with `rel="preload"`. `SCRIPT` and `STYLE` are also
 * valid with `rel="modulepreload"`.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/link#as
 */
enum AsValue: string
{
    /**
     * `audioworklet` — Applies to audio worklet modules, with `rel="modulepreload"`.
     */
    case AUDIOWORKLET = 'audioworklet';

    /**
     * `fetch` — Applies to fetch, XHR requests.
     *
     * Note: This value also requires the `crossorigin` attribute for CORS-enabled fetches.
     */
    case FETCH = 'fetch';

    /**
     * `font` — Applies to CSS @font-face.
     *
     * Note: This value also requires the `crossorigin` attribute for CORS-enabled fetches.
     */
    case FONT = 'font';

    /**
     * `image` — Applies to `<img>` and `<picture>` elements with srcset or imageset attributes,
     * SVG `<image>` elements, CSS `*-image` rules.
     */
    case IMAGE = 'image';

    /**
     * `json` — Applies to JSON modules, with `rel="modulepreload"`.
     */
    case JSON = 'json';

    /**
     * `paintworklet` — Applies to paint worklet modules, with `rel="modulepreload"`.
     */
    case PAINTWORKLET = 'paintworklet';

    /**
     * `script` — Applies to `<script>` elements, Worker `importScripts`.
     */
    case SCRIPT = 'script';

    /**
     * `serviceworker` — Applies to service worker modules, with `rel="modulepreload"`.
     */
    case SERVICEWORKER = 'serviceworker';

    /**
     * `sharedworker` — Applies to shared worker modules, with `rel="modulepreload"`.
     */
    case SHAREDWORKER = 'sharedworker';

    /**
     * `style` — Applies to `<link rel=stylesheet>` elements, CSS `@import`.
     */
    case STYLE = 'style';

    /**
     * `text` — Applies to text modules, with `rel="modulepreload"`.
     */
    case TEXT = 'text';

    /**
     * `track` — Applies to `<track>` elements.
     */
    case TRACK = 'track';

    /**
     * `worker` — Applies to dedicated worker modules, with `rel="modulepreload"`.
     */
    case WORKER = 'worker';
}
