<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Linq;

/**
 * Stub generated from .NET type Newtonsoft.Json.Linq.JObject
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a JSON object.
 */
class JObject extends \Newtonsoft\Json\Linq\JContainer implements \System\ComponentModel\INotifyPropertyChanged, \System\ComponentModel\ICustomTypeDescriptor, \System\ComponentModel\INotifyPropertyChanging
{
    /**
     * @var \Newtonsoft\Json\Linq\JTokenType
     * Gets the node type for this .
     */
    public $Type;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a property value changes.
     * Use: $hook = $this->PropertyChanged->add(callable $callback);
     */
    public $PropertyChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a property value is changing.
     * Use: $hook = $this->PropertyChanging->add(callable $callback);
     */
    public $PropertyChanging;

    /**
     * @method \Newtonsoft\Json\Linq\JProperty Property(string $name, \System\StringComparison $comparison)
     * @method \Newtonsoft\Json\Linq\JObject Load(\Newtonsoft\Json\JsonReader $reader, \Newtonsoft\Json\Linq\JsonLoadSettings $settings)
     * @method \Newtonsoft\Json\Linq\JObject Parse(string $json, \Newtonsoft\Json\Linq\JsonLoadSettings $settings)
     * @method \Newtonsoft\Json\Linq\JObject FromObject(\System\Object $o, \Newtonsoft\Json\JsonSerializer $jsonSerializer)
     * @method \Newtonsoft\Json\Linq\JToken GetValue(string $propertyName, \System\StringComparison $comparison)
     */
    /**
     * Writes this token to a  asynchronously.
     * @param \Newtonsoft\Json\JsonWriter $writer A  into which this method will write.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests.
     * @param array $converters A collection of  which will be used when writing the token.
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous write operation.
     */
    public function WriteToAsync($writer, $cancellationToken, $converters) {}

    /**
     * Gets a  with the specified name.
     * @param string $name The property name.
     * @return \Newtonsoft\Json\Linq\JProperty A  with the specified name or null.
     */
    public function Property($name) {}

    /**
     * Loads a  from a .
     * @param \Newtonsoft\Json\JsonReader $reader A  that will be read for the content of the .
     * @return \Newtonsoft\Json\Linq\JObject A  that contains the JSON that was read from the specified .
     */
    public static function Load($reader) {}

    /**
     * Load a  from a string that contains JSON.
     * @param string $json A  that contains JSON.
     * @return \Newtonsoft\Json\Linq\JObject A  populated from the string that contains JSON.
     */
    public static function Parse($json) {}

    /**
     * Creates a  from an object.
     * @param \System\Object $o The object that will be used to create .
     * @return \Newtonsoft\Json\Linq\JObject A  with the values of the specified object.
     */
    public static function FromObject($o) {}

    /**
     * Writes this token to a .
     * @param \Newtonsoft\Json\JsonWriter $writer A  into which this method will write.
     * @param array $converters A collection of  which will be used when writing the token.
     * @return void
     */
    public function WriteTo($writer, $converters) {}

    /**
     * Gets the  with the specified property name.
     * @param string $propertyName Name of the property.
     * @return \Newtonsoft\Json\Linq\JToken The  with the specified property name.
     */
    public function GetValue($propertyName) {}

    /**
     * Adds the specified property name.
     * @param string $propertyName Name of the property.
     * @param \Newtonsoft\Json\Linq\JToken $value The value.
     * @return void
     */
    public function Add($propertyName, $value) {}

    /**
     * Determines whether the JSON object has the specified property name.
     * @param string $propertyName Name of the property.
     * @return bool true if the JSON object has the specified property name; otherwise, false.
     */
    public function ContainsKey($propertyName) {}

    /**
     * Removes the property with the specified name.
     * @param string $propertyName Name of the property.
     * @return bool true if item was successfully removed; otherwise, false.
     */
    public function Remove($propertyName) {}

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

    /**
     * @return \System\ComponentModel\AttributeCollection
     */
    public function GetAttributes() {}

    /**
     * @return string
     */
    public function GetClassName() {}

    /**
     * @return string
     */
    public function GetComponentName() {}

    /**
     * @return \System\ComponentModel\TypeConverter
     */
    public function GetConverter() {}

    /**
     * @return \System\ComponentModel\EventDescriptor
     */
    public function GetDefaultEvent() {}

    /**
     * @return \System\ComponentModel\PropertyDescriptor
     */
    public function GetDefaultProperty() {}

    /**
     * @param \System\Type $editorBaseType
     * @return \System\Object
     */
    public function GetEditor($editorBaseType) {}

    /**
     * @return \System\ComponentModel\EventDescriptorCollection
     */
    public function GetEvents() {}

    /**
     * @return \System\ComponentModel\PropertyDescriptorCollection
     */
    public function GetProperties() {}

    /**
     * @param \System\ComponentModel\PropertyDescriptor $pd
     * @return \System\Object
     */
    public function GetPropertyOwner($pd) {}

    /**
     * @return \System\ComponentModel\TypeConverter
     */
    public function GetConverterFromRegisteredType() {}

    /**
     * @return \System\ComponentModel\EventDescriptorCollection
     */
    public function GetEventsFromRegisteredType() {}

    /**
     * @return \System\ComponentModel\PropertyDescriptorCollection
     */
    public function GetPropertiesFromRegisteredType() {}

    /**
     * @param \System\ComponentModel\PropertyChangingEventHandler $value
     * @return void
     */
    public function add_PropertyChanging($value) {}

    /**
     * @param \System\ComponentModel\PropertyChangingEventHandler $value
     * @return void
     */
    public function remove_PropertyChanging($value) {}

}
