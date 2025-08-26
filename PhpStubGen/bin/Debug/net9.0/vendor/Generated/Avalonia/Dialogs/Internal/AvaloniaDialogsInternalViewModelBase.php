<?php
declare(strict_types=1);

namespace Avalonia\Dialogs\Internal;

/**
 * Stub generated from .NET type Avalonia.Dialogs.Internal.AvaloniaDialogsInternalViewModelBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class AvaloniaDialogsInternalViewModelBase implements \System\ComponentModel\INotifyPropertyChanged
{
    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->PropertyChanged->add(callable $callback);
     */
    public $PropertyChanged;

    /**
     * @param \System\ComponentModel\PropertyChangedEventHandler $value
     * @return void
     */
    public function add_PropertyChanged($value) {}

    /**
     * @param \System\ComponentModel\PropertyChangedEventHandler $value
     * @return void
     */
    public function remove_PropertyChanged($value) {}

}
