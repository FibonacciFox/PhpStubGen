<?php
declare(strict_types=1);

namespace Avalonia\Data;

/**
 * Stub generated from .NET type Avalonia.Data.BindingNotification
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a binding notification that can be a valid binding value, or a binding or data validation error.
 */
class BindingNotification
{
    /**
     * @var \System\Object
     * Gets the value that should be passed to the target when is true.
     */
    public $Value;

    /**
     * @var bool
     * Gets a value indicating whether  should be pushed to the target.
     */
    public $HasValue;

    /**
     * @var \System\Exception
     * Gets the error that occurred on the source, if any.
     */
    public $Error;

    /**
     * @var \Avalonia\Data\BindingErrorType
     * Gets the type of error that  represents, if any.
     */
    public $ErrorType;

    /**
     * @method bool Equals(\Avalonia\Data\BindingNotification $other)
     */
    /**
     * Gets a value from an object that may be a .
     * @param \System\Object $o The object.
     * @return \System\Object The value.
     */
    public static function ExtractValue($o) {}

    /**
     * Updates the value of an object that may be a .
     * @param \System\Object $o The object that may be a binding notification.
     * @param \System\Object $value The new value.
     * @return \System\Object The updated binding notification if  is a binding notification; otherwise .
     */
    public static function UpdateValue($o, $value) {}

    /**
     * Gets an exception from an object that may be a .
     * @param \System\Object $o The object.
     * @return \System\Object The value.
     */
    public static function ExtractError($o) {}

    /**
     * Compares an object to an instance of  for equality.
     * @param \System\Object $obj The object to compare.
     * @return bool true if the two instances are equal; otherwise false.
     */
    public function Equals($obj) {}

    /**
     * Gets the hash code for this instance of .
     * @return int A hash code.
     */
    public function GetHashCode() {}

    /**
     * Adds an error to the .
     * @param \System\Exception $e The error to add.
     * @param \Avalonia\Data\BindingErrorType $type The error type.
     * @return void
     */
    public function AddError($e, $type) {}

    /**
     * Removes the  and makes  return null.
     * @return void
     */
    public function ClearValue() {}

    /**
     * Sets the .
     * @param \System\Object $value
     * @return void
     */
    public function SetValue($value) {}

    /**
     * @return string
     */
    public function ToString() {}

}
