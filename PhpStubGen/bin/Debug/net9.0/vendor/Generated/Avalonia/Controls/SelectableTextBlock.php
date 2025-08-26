<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.SelectableTextBlock
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A control that displays a block of formatted text.
 */
class SelectableTextBlock extends \Avalonia\Controls\TextBlock
{
    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets the brush that highlights selected text.
     */
    public $SelectionBrush;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets a brush that is used for the foreground of selected text
     */
    public $SelectionForegroundBrush;

    /**
     * @var int
     * Gets or sets a character index for the beginning of the current selection.
     */
    public $SelectionStart;

    /**
     * @var int
     * Gets or sets a character index for the end of the current selection.
     */
    public $SelectionEnd;

    /**
     * @var string
     * Gets the content of the current selection.
     */
    public $SelectedText;

    /**
     * @var bool
     * Property for determining if the Copy command can be executed.
     */
    public $CanCopy;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->CopyingToClipboard->add(callable $callback);
     */
    public $CopyingToClipboard;

    /**
     * Copies the current selection to the Clipboard.
     * @return void
     */
    public function Copy() {}

    /**
     * Select all text in the TextBox
     * @return void
     */
    public function SelectAll() {}

    /**
     * Clears the current selection
     * @return void
     */
    public function ClearSelection() {}

}
