<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Bson;

/**
 * Stub generated from .NET type Newtonsoft.Json.Bson.BsonWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a writer that provides a fast, non-cached, forward-only way of generating BSON data.
 */
class BsonWriter extends \Newtonsoft\Json\JsonWriter
{
    /**
     * @var \System\DateTimeKind
     * Gets or sets the  used when writing  values to BSON. When set to  no conversion will occur.
     */
    public $DateTimeKindHandling;

    /**
     * @method void WriteValue(string $value)
     * @method void WriteValue(int $value)
     * @method void WriteValue(int $value)
     * @method void WriteValue(int $value)
     * @method void WriteValue(int $value)
     * @method void WriteValue(float $value)
     * @method void WriteValue(float $value)
     * @method void WriteValue(bool $value)
     * @method void WriteValue(int $value)
     * @method void WriteValue(int $value)
     * @method void WriteValue(\System\Char $value)
     * @method void WriteValue(int $value)
     * @method void WriteValue(int $value)
     * @method void WriteValue(float $value)
     * @method void WriteValue(\System\DateTime $value)
     * @method void WriteValue(\System\DateTimeOffset $value)
     * @method void WriteValue(array $value)
     * @method void WriteValue(\System\Guid $value)
     * @method void WriteValue(\System\TimeSpan $value)
     * @method void WriteValue(\System\Uri $value)
     */
    /**
     * Flushes whatever is in the buffer to the underlying  and also flushes the underlying stream.
     * @return void
     */
    public function Flush() {}

    /**
     * Writes a comment /*...*∕ containing the specified text.
     * @param string $text Text to place inside the comment.
     * @return void
     */
    public function WriteComment($text) {}

    /**
     * Writes the start of a constructor with the given name.
     * @param string $name The name of the constructor.
     * @return void
     */
    public function WriteStartConstructor($name) {}

    /**
     * Writes raw JSON.
     * @param string $json The raw JSON to write.
     * @return void
     */
    public function WriteRaw($json) {}

    /**
     * Writes raw JSON where a value is expected and updates the writer's state.
     * @param string $json The raw JSON to write.
     * @return void
     */
    public function WriteRawValue($json) {}

    /**
     * Writes the beginning of a JSON array.
     * @return void
     */
    public function WriteStartArray() {}

    /**
     * Writes the beginning of a JSON object.
     * @return void
     */
    public function WriteStartObject() {}

    /**
     * Writes the property name of a name/value pair on a JSON object.
     * @param string $name The name of the property.
     * @return void
     */
    public function WritePropertyName($name) {}

    /**
     * Closes this writer. If  is set to true, the underlying  is also closed. If  is set to true, the JSON is auto-completed.
     * @return void
     */
    public function Close() {}

    /**
     * Writes a  value. An error will raised if the value cannot be written as a single JSON token.
     * @param \System\Object $value The  value to write.
     * @return void
     */
    public function WriteValue($value) {}

    /**
     * Writes a null value.
     * @return void
     */
    public function WriteNull() {}

    /**
     * Writes an undefined value.
     * @return void
     */
    public function WriteUndefined() {}

    /**
     * Writes a [] value that represents a BSON object id.
     * @param array $value The Object ID value to write.
     * @return void
     */
    public function WriteObjectId($value) {}

    /**
     * Writes a BSON regex.
     * @param string $pattern The regex pattern.
     * @param string $options The regex options.
     * @return void
     */
    public function WriteRegex($pattern, $options) {}

}
