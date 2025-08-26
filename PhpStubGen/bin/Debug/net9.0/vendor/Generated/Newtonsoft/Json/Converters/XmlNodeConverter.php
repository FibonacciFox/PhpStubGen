<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Converters;

/**
 * Stub generated from .NET type Newtonsoft.Json.Converters.XmlNodeConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Converts XML to and from JSON.
 */
class XmlNodeConverter extends \Newtonsoft\Json\JsonConverter
{
    /**
     * @var string
     * Gets or sets the name of the root element to insert when deserializing to XML if the JSON structure has produced multiple root elements.
     */
    public $DeserializeRootElementName;

    /**
     * @var bool
     * Gets or sets a value to indicate whether to write the Json.NET array attribute. This attribute helps preserve arrays when converting the written XML back to JSON.
     */
    public $WriteArrayAttribute;

    /**
     * @var bool
     * Gets or sets a value indicating whether to write the root JSON object.
     */
    public $OmitRootObject;

    /**
     * @var bool
     * Gets or sets a value indicating whether to encode special characters when converting JSON to XML. If true, special characters like ':', '@', '?', '#' and '$' in JSON property names aren't used to specify XML namespaces, attributes or processing directives. Instead special characters are encoded and written as part of the XML element name.
     */
    public $EncodeSpecialCharacters;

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
     * Determines whether this instance can convert the specified value type.
     * @param \System\Type $valueType Type of the value.
     * @return bool true if this instance can convert the specified value type; otherwise, false.
     */
    public function CanConvert($valueType) {}

}
