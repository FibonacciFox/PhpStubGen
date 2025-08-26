<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Button
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A standard button control.
 */
class Button extends \Avalonia\Controls\ContentControl implements \Avalonia\Input\ICommandSource, \Avalonia\Input\IClickableControl
{
    /**
     * @var \Avalonia\Controls\ClickMode
     * Gets or sets a value indicating how the  should react to clicks.
     */
    public $ClickMode;

    /**
     * @var \System\Windows\Input\ICommand
     * Gets or sets an  to be invoked when the button is clicked.
     */
    public $Command;

    /**
     * @var \Avalonia\Input\KeyGesture
     * Gets or sets an  associated with this control
     */
    public $HotKey;

    /**
     * @var \System\Object
     * Gets or sets a parameter to be passed to the .
     */
    public $CommandParameter;

    /**
     * @var bool
     * Gets or sets a value indicating whether the button is the default button for the window.
     */
    public $IsDefault;

    /**
     * @var bool
     * Gets or sets a value indicating whether the button is the Cancel button for the window.
     */
    public $IsCancel;

    /**
     * @var bool
     * Gets or sets a value indicating whether the button is currently pressed.
     */
    public $IsPressed;

    /**
     * @var \Avalonia\Controls\Primitives\FlyoutBase
     * Gets or sets the Flyout that should be shown with this button.
     */
    public $Flyout;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the user clicks the button.
     * Use: $hook = $this->Click->add(callable $callback);
     */
    public $Click;

    /**
     * @return \System\Windows\Input\ICommand
     */
    public function get_Command() {}

    /**
     * @return \System\Object
     */
    public function get_CommandParameter() {}

    /**
     * Called for the CanExecuteChanged event when changes are detected.
     * @param \System\Object $sender The event sender.
     * @param \System\EventArgs $e The event args.
     * @return void
     */
    public function CanExecuteChanged($sender, $e) {}

    /**
     * @return bool
     */
    public function get_IsEffectivelyEnabled() {}

    /**
     * @return void
     */
    public function RaiseClick() {}

}
