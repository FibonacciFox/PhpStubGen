<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.SplitButton
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A button with primary and secondary parts that can each be pressed separately. The primary part behaves like a  and the secondary part opens a flyout.
 */
class SplitButton extends \Avalonia\Controls\ContentControl implements \Avalonia\Input\ICommandSource, \Avalonia\Input\IClickableControl
{
    /**
     * @var \System\Windows\Input\ICommand
     * Gets or sets the  invoked when the primary part is pressed.
     */
    public $Command;

    /**
     * @var \System\Object
     * Gets or sets a parameter to be passed to the .
     */
    public $CommandParameter;

    /**
     * @var \Avalonia\Controls\Primitives\FlyoutBase
     * Gets or sets the  that is shown when the secondary part is pressed.
     */
    public $Flyout;

    /**
     * @var \Avalonia\Input\KeyGesture
     * Gets or sets an  associated with this control
     */
    public $HotKey;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the user presses the primary part of the .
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
