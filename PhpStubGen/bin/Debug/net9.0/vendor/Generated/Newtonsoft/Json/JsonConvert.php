<?php
declare(strict_types=1);

namespace Newtonsoft\Json;

/**
 * Stub generated from .NET type Newtonsoft.Json.JsonConvert
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides methods for converting between .NET types and JSON types.
 */
abstract class JsonConvert
{
    /**
     * @method string ToString(\System\DateTime $value, \Newtonsoft\Json\DateFormatHandling $format, \Newtonsoft\Json\DateTimeZoneHandling $timeZoneHandling)
     * @method string ToString(\System\DateTimeOffset $value)
     * @method string ToString(\System\DateTimeOffset $value, \Newtonsoft\Json\DateFormatHandling $format)
     * @method string ToString(bool $value)
     * @method string ToString(\System\Char $value)
     * @method string ToString(\System\Enum $value)
     * @method string ToString(int $value)
     * @method string ToString(int $value)
     * @method string ToString(int $value)
     * @method string ToString(int $value)
     * @method string ToString(int $value)
     * @method string ToString(int $value)
     * @method string ToString(float $value)
     * @method string ToString(float $value)
     * @method string ToString(int $value)
     * @method string ToString(int $value)
     * @method string ToString(float $value)
     * @method string ToString(\System\Guid $value)
     * @method string ToString(\System\TimeSpan $value)
     * @method string ToString(\System\Uri $value)
     * @method string ToString(string $value)
     * @method string ToString(string $value, \System\Char $delimiter)
     * @method string ToString(string $value, \System\Char $delimiter, \Newtonsoft\Json\StringEscapeHandling $stringEscapeHandling)
     * @method string ToString(\System\Object $value)
     * @method string SerializeObject(\System\Object $value, \Newtonsoft\Json\Formatting $formatting)
     * @method string SerializeObject(\System\Object $value, array $converters)
     * @method string SerializeObject(\System\Object $value, \Newtonsoft\Json\Formatting $formatting, array $converters)
     * @method string SerializeObject(\System\Object $value, \Newtonsoft\Json\JsonSerializerSettings $settings)
     * @method string SerializeObject(\System\Object $value, \System\Type $type, \Newtonsoft\Json\JsonSerializerSettings $settings)
     * @method string SerializeObject(\System\Object $value, \Newtonsoft\Json\Formatting $formatting, \Newtonsoft\Json\JsonSerializerSettings $settings)
     * @method string SerializeObject(\System\Object $value, \System\Type $type, \Newtonsoft\Json\Formatting $formatting, \Newtonsoft\Json\JsonSerializerSettings $settings)
     * @method \System\Object DeserializeObject(string $value, \Newtonsoft\Json\JsonSerializerSettings $settings)
     * @method \System\Object DeserializeObject(string $value, \System\Type $type)
     * @method \System\Object DeserializeObject(string $value, \System\Type $type, array $converters)
     * @method \System\Object DeserializeObject(string $value, \System\Type $type, \Newtonsoft\Json\JsonSerializerSettings $settings)
     * @method void PopulateObject(string $value, \System\Object $target, \Newtonsoft\Json\JsonSerializerSettings $settings)
     * @method string SerializeXmlNode(\System\Xml\XmlNode $node, \Newtonsoft\Json\Formatting $formatting)
     * @method string SerializeXmlNode(\System\Xml\XmlNode $node, \Newtonsoft\Json\Formatting $formatting, bool $omitRootObject)
     * @method \System\Xml\XmlDocument DeserializeXmlNode(string $value, string $deserializeRootElementName)
     * @method \System\Xml\XmlDocument DeserializeXmlNode(string $value, string $deserializeRootElementName, bool $writeArrayAttribute)
     * @method \System\Xml\XmlDocument DeserializeXmlNode(string $value, string $deserializeRootElementName, bool $writeArrayAttribute, bool $encodeSpecialCharacters)
     * @method string SerializeXNode(\System\Xml\Linq\XObject $node, \Newtonsoft\Json\Formatting $formatting)
     * @method string SerializeXNode(\System\Xml\Linq\XObject $node, \Newtonsoft\Json\Formatting $formatting, bool $omitRootObject)
     * @method \System\Xml\Linq\XDocument DeserializeXNode(string $value, string $deserializeRootElementName)
     * @method \System\Xml\Linq\XDocument DeserializeXNode(string $value, string $deserializeRootElementName, bool $writeArrayAttribute)
     * @method \System\Xml\Linq\XDocument DeserializeXNode(string $value, string $deserializeRootElementName, bool $writeArrayAttribute, bool $encodeSpecialCharacters)
     */
    /**
     * Converts the  to its JSON string representation.
     * @param \System\DateTime $value The value to convert.
     * @return string A JSON string representation of the .
     */
    public static function ToString($value) {}

    /**
     * Serializes the specified object to a JSON string.
     * @param \System\Object $value The object to serialize.
     * @return string A JSON string representation of the object.
     */
    public static function SerializeObject($value) {}

    /**
     * Deserializes the JSON to a .NET object.
     * @param string $value The JSON to deserialize.
     * @return \System\Object The deserialized object from the JSON string.
     */
    public static function DeserializeObject($value) {}

    /**
     * Populates the object with values from the JSON string.
     * @param string $value The JSON to populate values from.
     * @param \System\Object $target The target object to populate values onto.
     * @return void
     */
    public static function PopulateObject($value, $target) {}

    /**
     * Serializes the  to a JSON string.
     * @param \System\Xml\XmlNode $node The node to serialize.
     * @return string A JSON string of the .
     */
    public static function SerializeXmlNode($node) {}

    /**
     * Deserializes the  from a JSON string.
     * @param string $value The JSON string.
     * @return \System\Xml\XmlDocument The deserialized .
     */
    public static function DeserializeXmlNode($value) {}

    /**
     * Serializes the  to a JSON string.
     * @param \System\Xml\Linq\XObject $node The node to convert to JSON.
     * @return string A JSON string of the .
     */
    public static function SerializeXNode($node) {}

    /**
     * Deserializes the  from a JSON string.
     * @param string $value The JSON string.
     * @return \System\Xml\Linq\XDocument The deserialized .
     */
    public static function DeserializeXNode($value) {}

}
