<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.KeyboardDevice
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class KeyboardDevice implements \Avalonia\Input\IKeyboardDevice, \System\ComponentModel\INotifyPropertyChanged
{
    /**
     * @var \Avalonia\Input\IInputManager
     */
    public $InputManager;

    /**
     * @var \Avalonia\Input\IFocusManager
     */
    public $FocusManager;

    /**
     * @var \Avalonia\Input\IInputElement
     */
    public $FocusedElement;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->PropertyChanged->add(callable $callback);
     */
    public $PropertyChanged;

    /**
     * @param \Avalonia\Input\IInputElement $element
     * @param \Avalonia\Input\NavigationMethod $method
     * @param \Avalonia\Input\KeyModifiers $keyModifiers
     * @return void
     */
    public function SetFocusedElement($element, $method, $keyModifiers) {}

    /**
     * @param \Avalonia\Input\Raw\RawInputEventArgs $e
     * @return void
     */
    public function ProcessRawEvent($e) {}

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
