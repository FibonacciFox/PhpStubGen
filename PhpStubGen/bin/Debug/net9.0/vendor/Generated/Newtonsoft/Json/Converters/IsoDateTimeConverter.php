<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Converters;

/**
 * Stub generated from .NET type Newtonsoft.Json.Converters.IsoDateTimeConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Converts a  to and from the ISO 8601 date format (e.g. "2008-04-12T12:53Z").
 */
class IsoDateTimeConverter extends \Newtonsoft\Json\Converters\DateTimeConverterBase
{
    /**
     * @var \System\Globalization\DateTimeStyles
     * Gets or sets the date time styles used when converting a date to and from JSON.
     */
    public $DateTimeStyles;

    /**
     * @var string
     * Gets or sets the date time format used when converting a date to and from JSON.
     */
    public $DateTimeFormat;

    /**
     * @var \System\Globalization\CultureInfo
     * Gets or sets the culture used when converting a date to and from JSON.
     */
    public $Culture;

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

}
