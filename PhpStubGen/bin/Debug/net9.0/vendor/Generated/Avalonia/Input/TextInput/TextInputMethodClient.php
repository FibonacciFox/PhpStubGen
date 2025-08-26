<?php
declare(strict_types=1);

namespace Avalonia\Input\TextInput;

/**
 * Stub generated from .NET type Avalonia.Input.TextInput.TextInputMethodClient
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class TextInputMethodClient
{
    /**
     * @var \Avalonia\Visual
     * The visual that's showing the text
     */
    public $TextViewVisual;

    /**
     * @var bool
     * Indicates if TextViewVisual is capable of displaying non-committed input on the cursor position
     */
    public $SupportsPreedit;

    /**
     * @var bool
     * Indicates if text input client is capable of providing the text around the cursor
     */
    public $SupportsSurroundingText;

    /**
     * @var string
     * Returns the text around the cursor, usually the current paragraph
     */
    public $SurroundingText;

    /**
     * @var \Avalonia\Rect
     * Gets the cursor rectangle relative to the TextViewVisual
     */
    public $CursorRectangle;

    /**
     * @var \Avalonia\Input\TextInput\TextSelection
     * Gets or sets the curent selection range within current surrounding text.
     */
    public $Selection;

    /**
     * @var \Pchp\Core\ClrEvent
     * Fires when the text view visual has changed
     * Use: $hook = $this->TextViewVisualChanged->add(callable $callback);
     */
    public $TextViewVisualChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Fires when the cursor rectangle has changed
     * Use: $hook = $this->CursorRectangleChanged->add(callable $callback);
     */
    public $CursorRectangleChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Fires when the surrounding text has changed
     * Use: $hook = $this->SurroundingTextChanged->add(callable $callback);
     */
    public $SurroundingTextChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Fires when the selection has changed
     * Use: $hook = $this->SelectionChanged->add(callable $callback);
     */
    public $SelectionChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Fires when client wants to reset IME state
     * Use: $hook = $this->ResetRequested->add(callable $callback);
     */
    public $ResetRequested;

    /**
     * @var \Pchp\Core\ClrEvent
     * Fires when client requests the input panel be opened.
     * Use: $hook = $this->InputPaneActivationRequested->add(callable $callback);
     */
    public $InputPaneActivationRequested;

    /**
     * Sets the non-committed input string
     * @param string $preeditText
     * @return void
     */
    public function SetPreeditText($preeditText) {}

    /**
     * Execute specific context menu actions
     * @param \Avalonia\Input\TextInput\ContextMenuAction $action The  to perform
     * @return void
     */
    public function ExecuteContextMenuAction($action) {}

    /**
     * @return void
     */
    public function ShowInputPanel() {}

}
