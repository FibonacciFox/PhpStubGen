<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.TextBox
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a control that can be used to display or edit unformatted text.
 */
class TextBox extends \Avalonia\Controls\Primitives\TemplatedControl
{
    /**
     * @var \Avalonia\Input\KeyGesture
     * Gets a platform-specific  for the Cut action
     */
    public static $CutGesture;

    /**
     * @var \Avalonia\Input\KeyGesture
     * Gets a platform-specific  for the Copy action
     */
    public static $CopyGesture;

    /**
     * @var \Avalonia\Input\KeyGesture
     * Gets a platform-specific  for the Paste action
     */
    public static $PasteGesture;

    /**
     * @var bool
     * Gets or sets a value that determines whether the TextBox shows a selection highlight when it is not focused.
     */
    public $IsInactiveSelectionHighlightEnabled;

    /**
     * @var bool
     * Gets or sets a value that determines whether the TextBox clears its selection after it loses focus.
     */
    public $ClearSelectionOnLostFocus;

    /**
     * @var bool
     * Gets or sets a value that determines whether the TextBox allows and displays newline or return characters
     */
    public $AcceptsReturn;

    /**
     * @var bool
     * Gets or sets a value that determins whether the TextBox allows and displays tabs
     */
    public $AcceptsTab;

    /**
     * @var int
     * Gets or sets the index of the text caret
     */
    public $CaretIndex;

    /**
     * @var bool
     * Gets or sets a value whether this TextBox is read-only
     */
    public $IsReadOnly;

    /**
     * @var \System\Char
     * Gets or sets the  that should be used for password masking
     */
    public $PasswordChar;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets a brush that is used to highlight selected text
     */
    public $SelectionBrush;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets a brush that is used for the foreground of selected text
     */
    public $SelectionForegroundBrush;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets a brush that is used for the text caret
     */
    public $CaretBrush;

    /**
     * @var \System\TimeSpan
     */
    public $CaretBlinkInterval;

    /**
     * @var int
     * Gets or sets the starting position of the text selected in the TextBox
     */
    public $SelectionStart;

    /**
     * @var int
     * Gets or sets the end position of the text selected in the TextBox
     */
    public $SelectionEnd;

    /**
     * @var int
     * Gets or sets the maximum number of characters that the  can accept. This constraint only applies for manually entered (user-inputted) text.
     */
    public $MaxLength;

    /**
     * @var int
     * Gets or sets the maximum number of visible lines to size to.
     */
    public $MaxLines;

    /**
     * @var int
     * Gets or sets the minimum number of visible lines to size to.
     */
    public $MinLines;

    /**
     * @var float
     * Gets or sets the spacing between characters
     */
    public $LetterSpacing;

    /**
     * @var float
     * Gets or sets the line height.
     */
    public $LineHeight;

    /**
     * @var string
     * Gets or sets the Text content of the TextBox
     */
    public $Text;

    /**
     * @var string
     * Gets or sets the text selected in the TextBox
     */
    public $SelectedText;

    /**
     * @var \Avalonia\Layout\HorizontalAlignment
     * Gets or sets the horizontal alignment of the content within the control.
     */
    public $HorizontalContentAlignment;

    /**
     * @var \Avalonia\Layout\VerticalAlignment
     * Gets or sets the vertical alignment of the content within the control.
     */
    public $VerticalContentAlignment;

    /**
     * @var \Avalonia\Media\TextAlignment
     * Gets or sets the  of the TextBox
     */
    public $TextAlignment;

    /**
     * @var string
     * Gets or sets the placeholder or descriptive text that is displayed even if the property is not yet set.
     */
    public $Watermark;

    /**
     * @var bool
     * Gets or sets a value indicating whether the  will still be shown above the even after a text value is set.
     */
    public $UseFloatingWatermark;

    /**
     * @var \System\Object
     * Gets or sets custom content that is positioned on the left side of the text layout box
     */
    public $InnerLeftContent;

    /**
     * @var \System\Object
     * Gets or sets custom content that is positioned on the right side of the text layout box
     */
    public $InnerRightContent;

    /**
     * @var bool
     * Gets or sets whether text masked by  should be revealed
     */
    public $RevealPassword;

    /**
     * @var \Avalonia\Media\TextWrapping
     * Gets or sets the  of the TextBox
     */
    public $TextWrapping;

    /**
     * @var string
     * Gets or sets which characters are inserted when Enter is pressed. Default:
     */
    public $NewLine;

    /**
     * @var bool
     * Property for determining if the Cut command can be executed.
     */
    public $CanCut;

    /**
     * @var bool
     * Property for determining if the Copy command can be executed.
     */
    public $CanCopy;

    /**
     * @var bool
     * Property for determining if the Paste command can be executed.
     */
    public $CanPaste;

    /**
     * @var bool
     * Property for determining whether undo/redo is enabled
     */
    public $IsUndoEnabled;

    /**
     * @var int
     * Gets or sets the maximum number of items that can reside in the Undo stack
     */
    public $UndoLimit;

    /**
     * @var bool
     * Gets a value that indicates whether the undo stack has an action that can be undone
     */
    public $CanUndo;

    /**
     * @var bool
     * Gets a value that indicates whether the redo stack has an action that can be redone
     */
    public $CanRedo;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when content is being copied to the clipboard
     * Use: $hook = $this->CopyingToClipboard->add(callable $callback);
     */
    public $CopyingToClipboard;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when content is being cut to the clipboard
     * Use: $hook = $this->CuttingToClipboard->add(callable $callback);
     */
    public $CuttingToClipboard;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when content is being pasted from the clipboard
     * Use: $hook = $this->PastingFromClipboard->add(callable $callback);
     */
    public $PastingFromClipboard;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs asynchronously after text changes and the new text is rendered.
     * Use: $hook = $this->TextChanged->add(callable $callback);
     */
    public $TextChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs synchronously when text starts to change but before it is rendered.
     * Use: $hook = $this->TextChanging->add(callable $callback);
     */
    public $TextChanging;

    /**
     * Clears the current selection, maintaining the
     * @return void
     */
    public function ClearSelection() {}

    /**
     * Get the number of lines in the TextBox.
     * @return int
     */
    public function GetLineCount() {}

    /**
     * Cuts the current text onto the clipboard
     * @return void
     */
    public function Cut() {}

    /**
     * Copies the current text onto the clipboard
     * @return void
     */
    public function Copy() {}

    /**
     * Pastes the current clipboard text content into the TextBox
     * @return void
     */
    public function Paste() {}

    /**
     * Clears the text in the TextBox
     * @return void
     */
    public function Clear() {}

    /**
     * Scroll the  to the specified line index.
     * @param int $lineIndex The line index to scroll to.
     * @return void
     */
    public function ScrollToLine($lineIndex) {}

    /**
     * Select all text in the TextBox
     * @return void
     */
    public function SelectAll() {}

    /**
     * Undoes the first action in the undo stack
     * @return void
     */
    public function Undo() {}

    /**
     * Reapplies the first item on the redo stack
     * @return void
     */
    public function Redo() {}

}
