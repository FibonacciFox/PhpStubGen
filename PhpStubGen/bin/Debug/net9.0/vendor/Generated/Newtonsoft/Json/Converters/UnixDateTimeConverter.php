<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Converters;

/**
 * Stub generated from .NET type Newtonsoft.Json.Converters.UnixDateTimeConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Converts a  to and from Unix epoch time
 */
class UnixDateTimeConverter extends \Newtonsoft\Json\Converters\DateTimeConverterBase
{
    /**
     * @var bool
     * Gets or sets a value indicating whether the dates before Unix epoch should converted to and from JSON.
     */
    public $AllowPreEpoch;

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

}
