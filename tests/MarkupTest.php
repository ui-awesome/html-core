<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\contracts\RenderableInterface;
use uiawesome\html\core\Markup;

/**
 * Unit tests for the {@see Markup} class.
 */
#[Group('core')]
final class MarkupTest extends TestCase
{
    public function testRenderReturnsTheMarkupUnchanged(): void
    {
        $html = "<svg viewBox=\"0 0 16 16\">\n  <path d='M0 0'/>\n</svg> &amp; <b>";

        $markup = new Markup($html);

        self::assertInstanceOf(
            RenderableInterface::class,
            $markup,
            'Component must accept it as a renderable.',
        );
        self::assertSame(
            $html,
            $markup->render(),
            'Trusted markup must not be encoded.',
        );
        self::assertSame(
            $html,
            (string) $markup,
            'Text conversion must give the same markup.',
        );
    }
}
