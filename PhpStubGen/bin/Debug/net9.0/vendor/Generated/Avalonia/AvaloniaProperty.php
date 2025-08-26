<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.AvaloniaProperty
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for avalonia properties.
 */
abstract class AvaloniaProperty implements \Avalonia\Data\Core\IPropertyInfo
{
    /**
     * @var string
     * Gets the name of the property.
     */
    public $Name;

    /**
     * @var \System\Type
     * Gets the type of the property's value.
     */
    public $PropertyType;

    /**
     * @var \System\Type
     * Gets the type of the class that registered the property.
     */
    public $OwnerType;

    /**
     * @var bool
     * Gets a value indicating whether the property inherits its value.
     */
    public $Inherits;

    /**
     * @var bool
     * Gets a value indicating whether this is an attached property.
     */
    public $IsAttached;

    /**
     * @var bool
     * Gets a value indicating whether this is a direct property.
     */
    public $IsDirect;

    /**
     * @var bool
     * Gets a value indicating whether this is a readonly property.
     */
    public $IsReadOnly;

    /**
     * @method bool Equals(\Avalonia\AvaloniaProperty $other)
     * @method \Avalonia\AvaloniaPropertyMetadata GetMetadata(\Avalonia\AvaloniaObject $owner)
     */
    /**
     * @param \System\Type $type
     * @return void
     */
    public function Unregister($type) {}

    /**
     * Returns a binding accessor that can be passed to 's [] operator to initiate a binding.
     * @return \Avalonia\Data\IndexerDescriptor A .
     */
    public function Bind() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Type $type The type for which to retrieve metadata.
     * @return \Avalonia\AvaloniaPropertyMetadata
     */
    public function GetMetadata($type) {}

    /**
     * Checks whether the  is valid for the property.
     * @param \System\Object $value The value.
     * @return bool True if the value is valid, otherwise false.
     */
    public function IsValidValue($value) {}

    /**
     * Gets the string representation of the property.
     * @return string The property's string representation.
     */
    public function ToString() {}

    /**
     * @return string
     */
    public function get_Name() {}

    /**
     * @param \System\Object $target
     * @return \System\Object
     */
    public function Get($target) {}

    /**
     * @param \System\Object $target
     * @param \System\Object $value
     * @return void
     */
    public function Set($target, $value) {}

    /**
     * @return bool
     */
    public function get_CanSet() {}

    /**
     * @return bool
     */
    public function get_CanGet() {}

    /**
     * @return \System\Type
     */
    public function get_PropertyType() {}

}
