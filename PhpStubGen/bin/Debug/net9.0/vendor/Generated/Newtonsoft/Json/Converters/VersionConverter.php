<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Converters;

/**
 * Stub generated from .NET type Newtonsoft.Json.Converters.VersionConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Converts a  to and from a string (e.g. "1.2.3.4").
 */
class VersionConverter extends \Newtonsoft\Json\JsonConverter
{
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
     * @param \System\Object $existingValue The existing property value of the JSON that is being converted.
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
