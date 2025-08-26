<?php
declare(strict_types=1);

namespace Avalonia\Controls\Presenters;

/**
 * Stub generated from .NET type Avalonia.Controls.Presenters.TextPresenter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class TextPresenter extends \Avalonia\Controls\Control
{
    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets a brush used to paint the control's background.
     */
    public $Background;

    /**
     * @var bool
     * Gets or sets a value that determines whether the TextPresenter shows a selection highlight.
     */
    public $ShowSelectionHighlight;

    /**
     * @var string
     * Gets or sets the text.
     */
    public $Text;

    /**
     * @var string
     */
    public $PreeditText;

    /**
     * @var \Avalonia\Media\FontFamily
     * Gets or sets the font family.
     */
    public $FontFamily;

    /**
     * @var \Avalonia\Media\FontFeatureCollection
     * Gets or sets the font family.
     */
    public $FontFeatures;

    /**
     * @var float
     * Gets or sets the font size.
     */
    public $FontSize;

    /**
     * @var \Avalonia\Media\FontStyle
     * Gets or sets the font style.
     */
    public $FontStyle;

    /**
     * @var \Avalonia\Media\FontWeight
     * Gets or sets the font weight.
     */
    public $FontWeight;

    /**
     * @var \Avalonia\Media\FontStretch
     * Gets or sets the font stretch.
     */
    public $FontStretch;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets a brush used to paint the text.
     */
    public $Foreground;

    /**
     * @var \Avalonia\Media\TextWrapping
     * Gets or sets the control's text wrapping mode.
     */
    public $TextWrapping;

    /**
     * @var float
     * Gets or sets the line height. By default, this is set to , which determines the appropriate height automatically.
     */
    public $LineHeight;

    /**
     * @var float
     * Gets or sets the letter spacing.
     */
    public $LetterSpacing;

    /**
     * @var \Avalonia\Media\TextAlignment
     * Gets or sets the text alignment.
     */
    public $TextAlignment;

    /**
     * @var \Avalonia\Media\TextFormatting\TextLayout
     * Gets the  used to render the text.
     */
    public $TextLayout;

    /**
     * @var int
     */
    public $CaretIndex;

    /**
     * @var \System\Char
     */
    public $PasswordChar;

    /**
     * @var bool
     */
    public $RevealPassword;

    /**
     * @var \Avalonia\Media\IBrush
     */
    public $SelectionBrush;

    /**
     * @var \Avalonia\Media\IBrush
     */
    public $SelectionForegroundBrush;

    /**
     * @var \Avalonia\Media\IBrush
     */
    public $CaretBrush;

    /**
     * @var \System\TimeSpan
     * Gets or sets the caret blink rate
     */
    public $CaretBlinkInterval;

    /**
     * @var int
     */
    public $SelectionStart;

    /**
     * @var int
     */
    public $SelectionEnd;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->CaretBoundsChanged->add(callable $callback);
     */
    public $CaretBoundsChanged;

    /**
     * @param \Avalonia\Media\DrawingContext $context
     * @return void
     */
    public function Render($context) {}

    /**
     * @return void
     */
    public function ShowCaret() {}

    /**
     * @return void
     */
    public function HideCaret() {}

    /**
     * @param int $textPosition
     * @param bool $trailingEdge
     * @return void
     */
    public function MoveCaretToTextPosition($textPosition, $trailingEdge = null) {}

    /**
     * @param \Avalonia\Point $point
     * @return void
     */
    public function MoveCaretToPoint($point) {}

    /**
     * @param \Avalonia\Media\TextFormatting\LogicalDirection $direction
     * @return void
     */
    public function MoveCaretVertical($direction = null) {}

    /**
     * @param \Avalonia\Media\TextFormatting\LogicalDirection $direction
     * @return \Avalonia\Media\CharacterHit
     */
    public function GetNextCharacterHit($direction = null) {}

    /**
     * @param \Avalonia\Media\TextFormatting\LogicalDirection $direction
     * @return void
     */
    public function MoveCaretHorizontal($direction = null) {}

}
