<?php
declare(strict_types=1);

namespace System\Text\Json;

/**
 * Stub generated from .NET type System.Text.Json.JsonElement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a specific JSON value within a .
 */
class JsonElement extends \System\ValueType
{
    /**
     * @var \System\Text\Json\JsonValueKind
     * Gets the type of the current JSON value.
     */
    public $ValueKind;

    /**
     * Gets the number of values contained within the current array value.
     * @return int The number of values contained within the current array value.
     */
    public function GetArrayLength() {}

    /**
     * @return int
     */
    public function GetPropertyCount() {}

    /**
     * Gets a  representing the value of a required property identified by .
     * @param string $propertyName The name of the property whose value is to be returned.
     * @return \System\Text\Json\JsonElement A  representing the value of the requested property.
     */
    public function GetProperty($propertyName) {}

    /**
     * Gets the value of the element as a .
     * @return bool The value of the element as a .
     */
    public function GetBoolean() {}

    /**
     * Gets the value of the element as a .
     * @return string The value of the element as a .
     */
    public function GetString() {}

    /**
     * Gets the value of the element as a byte array.
     * @return array The value decoded as a byte array.
     */
    public function GetBytesFromBase64() {}

    /**
     * Gets the current JSON number as an .
     * @return int The current JSON number as an .
     */
    public function GetSByte() {}

    /**
     * Gets the current JSON number as a .
     * @return int The current JSON number as a .
     */
    public function GetByte() {}

    /**
     * Gets the current JSON number as an .
     * @return int The current JSON number as an .
     */
    public function GetInt16() {}

    /**
     * Gets the current JSON number as a .
     * @return int The current JSON number as a .
     */
    public function GetUInt16() {}

    /**
     * Gets the current JSON number as an .
     * @return int The current JSON number as an .
     */
    public function GetInt32() {}

    /**
     * Gets the current JSON number as a .
     * @return int The current JSON number as a .
     */
    public function GetUInt32() {}

    /**
     * Gets the current JSON number as an .
     * @return int The current JSON number as an .
     */
    public function GetInt64() {}

    /**
     * Gets the current JSON number as a .
     * @return int The current JSON number as a .
     */
    public function GetUInt64() {}

    /**
     * Gets the current JSON number as a .
     * @return float The current JSON number as a .
     */
    public function GetDouble() {}

    /**
     * Gets the current JSON number as a .
     * @return float The current JSON number as a .
     */
    public function GetSingle() {}

    /**
     * Gets the current JSON number as a .
     * @return float The current JSON number as a .
     */
    public function GetDecimal() {}

    /**
     * Gets the value of the element as a .
     * @return \System\DateTime The value of the element as a .
     */
    public function GetDateTime() {}

    /**
     * Gets the value of the element as a .
     * @return \System\DateTimeOffset The value of the element as a .
     */
    public function GetDateTimeOffset() {}

    /**
     * Gets the value of the element as a .
     * @return \System\Guid The value of the element as a .
     */
    public function GetGuid() {}

    /**
     * Gets a string that represents the original input data backing this value.
     * @return string The original input data backing this value.
     */
    public function GetRawText() {}

    /**
     * @param \System\Text\Json\JsonElement $element1
     * @param \System\Text\Json\JsonElement $element2
     * @return bool
     */
    public static function DeepEquals($element1, $element2) {}

    /**
     * Compares a specified string to the string value of this element.
     * @param string $text The text to compare against.
     * @return bool if the string value of this element matches ; otherwise, .
     */
    public function ValueEquals($text) {}

    /**
     * Writes the element to the specified writer as a JSON value.
     * @param \System\Text\Json\Utf8JsonWriter $writer The writer to which to write the element.
     * @return void
     */
    public function WriteTo($writer) {}

    /**
     * Gets an enumerator to enumerate the values in the JSON array represented by this JsonElement.
     * @return \System\Text\Json\JsonElement\ArrayEnumerator An enumerator to enumerate the values in the JSON array represented by this JsonElement.
     */
    public function EnumerateArray() {}

    /**
     * Gets an enumerator to enumerate the properties in the JSON object represented by this JsonElement.
     * @return \System\Text\Json\JsonElement\ObjectEnumerator An enumerator to enumerate the properties in the JSON object represented by this JsonElement.
     */
    public function EnumerateObject() {}

    /**
     * Gets a string representation for the current value appropriate to the value type.
     * @return string A string representation for the current value appropriate to the value type.
     */
    public function ToString() {}

    /**
     * Gets a JsonElement that can be safely stored beyond the lifetime of the original .
     * @return \System\Text\Json\JsonElement A JsonElement that can be safely stored beyond the lifetime of the original .
     */
    public function Clone() {}

}
