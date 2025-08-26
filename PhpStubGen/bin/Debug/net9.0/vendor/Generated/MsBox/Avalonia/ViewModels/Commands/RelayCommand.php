<?php
declare(strict_types=1);

namespace MsBox\Avalonia\ViewModels\Commands;

/**
 * Stub generated from .NET type MsBox.Avalonia.ViewModels.Commands.RelayCommand
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RelayCommand implements \System\Windows\Input\ICommand
{
    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->CanExecuteChanged->add(callable $callback);
     */
    public $CanExecuteChanged;

    /**
     * @param \System\Object $parameter
     * @return bool
     */
    public function CanExecute($parameter) {}

    /**
     * @param \System\Object $parameter
     * @return void
     */
    public function Execute($parameter) {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function add_CanExecuteChanged($value) {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function remove_CanExecuteChanged($value) {}

}
