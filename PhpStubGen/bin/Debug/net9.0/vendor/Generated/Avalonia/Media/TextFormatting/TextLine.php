<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.TextLine
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a line of text that is used for text rendering.
 */
abstract class TextLine implements \System\IDisposable
{
    /**
     * @var int
     * Gets the first TextSource position of the current line.
     */
    public $FirstTextSourceIndex;

    /**
     * @var int
     * Gets the total number of TextSource positions of the current line.
     */
    public $Length;

    /**
     * @var \Avalonia\Media\TextFormatting\TextLineBreak
     * Gets the state of the line when broken by line breaking process.
     */
    public $TextLineBreak;

    /**
     * @var float
     * Gets the distance from the top to the baseline of the current TextLine object.
     */
    public $Baseline;

    /**
     * @var float
     * Gets the distance from the top-most to bottom-most black pixel in a line.
     */
    public $Extent;

    /**
     * @var bool
     * Gets a value that indicates whether the line is collapsed.
     */
    public $HasCollapsed;

    /**
     * @var bool
     * Gets a value that indicates whether content of the line overflows the specified paragraph width.
     */
    public $HasOverflowed;

    /**
     * @var float
     * Gets the height of a line of text.
     */
    public $Height;

    /**
     * @var int
     * Gets the number of newline characters at the end of a line.
     */
    public $NewLineLength;

    /**
     * @var float
     * Gets the distance that black pixels extend beyond the bottom alignment edge of a line.
     */
    public $OverhangAfter;

    /**
     * @var float
     * Gets the distance that black pixels extend prior to the left leading alignment edge of the line.
     */
    public $OverhangLeading;

    /**
     * @var float
     * Gets the distance that black pixels extend following the right trailing alignment edge of the line.
     */
    public $OverhangTrailing;

    /**
     * @var float
     * Gets the distance from the start of a paragraph to the starting point of a line.
     */
    public $Start;

    /**
     * @var int
     * Gets the number of whitespace code points beyond the last non-blank character in a line.
     */
    public $TrailingWhitespaceLength;

    /**
     * @var float
     * Gets the width of a line of text, excluding trailing whitespace characters.
     */
    public $Width;

    /**
     * @var float
     * Gets the width of a line of text, including trailing whitespace characters.
     */
    public $WidthIncludingTrailingWhitespace;

    /**
     * Draws the  at the given origin.
     * @param \Avalonia\Media\DrawingContext $drawingContext The drawing context.
     * @param \Avalonia\Point $lineOrigin
     * @return void
     */
    public function Draw($drawingContext, $lineOrigin) {}

    /**
     * Create a collapsed line based on collapsed text properties.
     * @param array $collapsingPropertiesList A list of objects that represent the collapsed text properties.
     * @return \Avalonia\Media\TextFormatting\TextLine A  value that represents a collapsed line that can be displayed.
     */
    public function Collapse($collapsingPropertiesList) {}

    /**
     * Create a justified line based on justification text properties.
     * @param \Avalonia\Media\TextFormatting\JustificationProperties $justificationProperties An object that represent the justification text properties.
     * @return void A  value that represents a justified line that can be displayed.
     */
    public function Justify($justificationProperties) {}

    /**
     * Gets the character hit corresponding to the specified distance from the beginning of the line.
     * @param float $distance A  value that represents the distance from the beginning of the line.
     * @return \Avalonia\Media\CharacterHit The  object at the specified distance from the beginning of the line.
     */
    public function GetCharacterHitFromDistance($distance) {}

    /**
     * Gets the distance from the beginning of the line to the specified character hit. .
     * @param \Avalonia\Media\CharacterHit $characterHit The  object whose distance you want to query.
     * @return float A  that represents the distance from the beginning of the line.
     */
    public function GetDistanceFromCharacterHit($characterHit) {}

    /**
     * Gets the next character hit for caret navigation.
     * @param \Avalonia\Media\CharacterHit $characterHit The current .
     * @return \Avalonia\Media\CharacterHit The next .
     */
    public function GetNextCaretCharacterHit($characterHit) {}

    /**
     * Gets the previous character hit for caret navigation.
     * @param \Avalonia\Media\CharacterHit $characterHit The current .
     * @return \Avalonia\Media\CharacterHit The previous .
     */
    public function GetPreviousCaretCharacterHit($characterHit) {}

    /**
     * Gets the previous character hit after backspacing.
     * @param \Avalonia\Media\CharacterHit $characterHit The current .
     * @return \Avalonia\Media\CharacterHit The  after backspacing.
     */
    public function GetBackspaceCaretCharacterHit($characterHit) {}

    /**
     * @return void
     */
    public function Dispose() {}

}
