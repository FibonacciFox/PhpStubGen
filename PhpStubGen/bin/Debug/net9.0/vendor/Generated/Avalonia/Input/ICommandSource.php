<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.ICommandSource
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An interface for classes that know how to invoke a Command.
 */
interface ICommandSource
{
    /**
     * @property \System\Windows\Input\ICommand $Command The command that will be executed when the class is "invoked." Classes that implement this interface should enable or disable based on the command's CanExecute return value. The property may be implemented as read-write if desired.
     * @property \System\Object $CommandParameter The parameter that will be passed to the command when executing the command. The property may be implemented as read-write if desired.
     * @property bool $IsEffectivelyEnabled Gets a value indicating whether this control and all its parents are enabled.
     */
    /**
     * Called for the CanExecuteChanged event when changes are detected.
     * @param \System\Object $sender The event sender.
     * @param \System\EventArgs $e The event args.
     * @return void
     */
    public function CanExecuteChanged($sender, $e);

}
