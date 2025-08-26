<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.AvaloniaObject
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An object with  support.
 */
class AvaloniaObject implements \Avalonia\Diagnostics\IAvaloniaObjectDebug, \System\ComponentModel\INotifyPropertyChanged
{
    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when a  value changes on this object.
     * Use: $hook = $this->PropertyChanged->add(callable $callback);
     */
    public $PropertyChanged;

    /**
     * Returns a value indicating whether the current thread is the UI thread.
     * @return bool true if the current thread is the UI thread; otherwise false.
     */
    public function CheckAccess() {}

    /**
     * Checks that the current thread is the UI thread and throws if not.
     * @return void
     */
    public function VerifyAccess() {}

    /**
     * Clears a 's local value.
     * @param \Avalonia\AvaloniaProperty $property The property.
     * @return void
     */
    public function ClearValue($property) {}

    /**
     * Compares two objects using reference equality.
     * @param \System\Object $obj The object to compare.
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * Gets the hash code for the object.
     * @return int
     */
    public function GetHashCode() {}

    /**
     * Gets a  value.
     * @param \Avalonia\AvaloniaProperty $property The property.
     * @return \System\Object The value.
     */
    public function GetValue($property) {}

    /**
     * Checks whether a  is animating.
     * @param \Avalonia\AvaloniaProperty $property The property.
     * @return bool True if the property is animating, otherwise false.
     */
    public function IsAnimating($property) {}

    /**
     * Checks whether a  is set on this object.
     * @param \Avalonia\AvaloniaProperty $property The property.
     * @return bool True if the property is set, otherwise false.
     */
    public function IsSet($property) {}

    /**
     * Sets a  value.
     * @param \Avalonia\AvaloniaProperty $property The property.
     * @param \System\Object $value The value.
     * @param \Avalonia\Data\BindingPriority $priority The priority of the value.
     * @return \System\IDisposable
     */
    public function SetValue($property, $value, $priority = null) {}

    /**
     * Sets the value of a dependency property without changing its value source.
     * @param \Avalonia\AvaloniaProperty $property The property.
     * @param \System\Object $value The value.
     * @return void
     */
    public function SetCurrentValue($property, $value) {}

    /**
     * Binds a  to an .
     * @param \Avalonia\AvaloniaProperty $property The property.
     * @param \Avalonia\Data\IBinding $binding The binding.
     * @return \Avalonia\Data\BindingExpressionBase The binding expression which represents the binding instance on this object.
     */
    public function Bind($property, $binding) {}

    /**
     * Coerces the specified .
     * @param \Avalonia\AvaloniaProperty $property The property.
     * @return void
     */
    public function CoerceValue($property) {}

    /**
     * Gets the subscriber list for the event.
     * @return array The subscribers or null if no subscribers.
     */
    public function GetPropertyChangedSubscribers() {}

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
