<?php

declare(strict_types=1);

namespace uiawesome\html\core\tests\attribute;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{Group, TestWith};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\HasControlName;
use uiawesome\html\core\tests\support\stub\TagInput;

/**
 * Unit tests for the {@see HasControlName} trait managing the `name` HTML attribute of form controls.
 */
#[Group('attribute')]
final class HasControlNameTest extends TestCase
{
    #[TestWith([' '])]
    #[TestWith(['Isindex'])]
    #[TestWith(['_charset_'])]
    #[TestWith(["isindex\n"])]
    public function testSetNameAllowedByHtml(string $name): void
    {
        self::assertSame(
            "<input name=\"{$name}\">",
            TagInput::tag()->name($name)->render(),
            'Any other name must be accepted.',
        );
    }

    public function testSetNameAttributeValue(): void
    {
        $input = TagInput::tag();
        $named = $input->name('User[email]');

        self::assertSame(
            '<input name="User[email]">',
            $named->render(),
            'Name must be rendered.',
        );
        self::assertSame(
            '<input>',
            $named->name(null)->render(),
            "'null' must remove the name.",
        );
        self::assertSame(
            '<input>',
            $input->render(),
            'Original control must not change.',
        );
    }

    #[TestWith([''])]
    #[TestWith(['isindex'])]
    public function testThrowInvalidArgumentExceptionForForbiddenName(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage($name, 'name', 'non-empty text other than "isindex"'),
        );

        TagInput::tag()->name($name);
    }
}
