<?php
declare(strict_types=1);

namespace Avalonia\Styling;

/**
 * Stub generated from .NET type Avalonia.Styling.Setter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A setter for a .
 */
class Setter extends \Avalonia\Styling\SetterBase implements \Avalonia\PropertyStore\IValueEntry, \Avalonia\Styling\ISetterInstance, \Avalonia\Animation\IAnimationSetter
{
    /**
     * @var \Avalonia\AvaloniaProperty
     * Gets or sets the property to set.
     */
    public $Property;

    /**
     * @var \System\Object
     * Gets or sets the property value.
     */
    public $Value;

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return \Avalonia\AvaloniaProperty
     */
    public function get_Property() {}

    /**
     * Checks whether the entry has a value, starting the entry if necessary.
     * @return bool
     */
    public function HasValue() {}

    /**
     * Gets the value associated with the entry.
     * @return \System\Object
     */
    public function GetValue() {}

    /**
     * Called when the value entry is removed from the value store.
     * @return void
     */
    public function Unsubscribe() {}

    /**
     * @param \Avalonia\AvaloniaProperty $value
     * @return void
     */
    public function set_Property($value) {}

    /**
     * @return \System\Object
     */
    public function get_Value() {}

    /**
     * @param \System\Object $value
     * @return void
     */
    public function set_Value($value) {}

}
