<?php
declare(strict_types=1);

namespace System\Windows\Input;

/**
 * Stub generated from .NET type System.Windows.Input.ICommand
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ICommand
{
    /**
     * @property \Pchp\Core\ClrEvent $CanExecuteChanged
     */
    /**
     * @param \System\Object $parameter
     * @return bool
     */
    public function CanExecute($parameter);

    /**
     * @param \System\Object $parameter
     * @return void
     */
    public function Execute($parameter);

}
