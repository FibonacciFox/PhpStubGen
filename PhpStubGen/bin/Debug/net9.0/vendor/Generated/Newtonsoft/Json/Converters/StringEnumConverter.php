<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Converters;

/**
 * Stub generated from .NET type Newtonsoft.Json.Converters.StringEnumConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Converts an  to and from its name string value.
 */
class StringEnumConverter extends \Newtonsoft\Json\JsonConverter
{
    /**
     * @var bool
     * Gets or sets a value indicating whether the written enum text should be camel case. The default value is false.
     */
    public $CamelCaseText;

    /**
     * @var \Newtonsoft\Json\Serialization\NamingStrategy
     * Gets or sets the naming strategy used to resolve how enum text is written.
     */
    public $NamingStrategy;

    /**
     * @var bool
     * Gets or sets a value indicating whether integer values are allowed when serializing and deserializing. The default value is true.
     */
    public $AllowIntegerValues;

    /**
     * Writes the JSON representation of the object.
     * @param \Newtonsoft\Json\JsonWriter $writer The  to write to.
     * @param \System\Object $value The value.
     * @param \Newtonsoft\Json\JsonSerializer $serializer The calling serializer.
     * @return void
     */
    public function WriteJson($writer, $value, $serializer) {}

    /**
     * Reads the JSON representation of the object.
     * @param \Newtonsoft\Json\JsonReader $reader The  to read from.
     * @param \System\Type $objectType Type of the object.
     * @param \System\Object $existingValue The existing value of object being read.
     * @param \Newtonsoft\Json\JsonSerializer $serializer The calling serializer.
     * @return \System\Object The object value.
     */
    public function ReadJson($reader, $objectType, $existingValue, $serializer) {}

    /**
     * Determines whether this instance can convert the specified object type.
     * @param \System\Type $objectType Type of the object.
     * @return bool true if this instance can convert the specified object type; otherwise, false.
     */
    public function CanConvert($objectType) {}

}
