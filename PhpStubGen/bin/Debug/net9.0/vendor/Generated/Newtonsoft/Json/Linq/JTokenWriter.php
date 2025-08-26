<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Linq;

/**
 * Stub generated from .NET type Newtonsoft.Json.Linq.JTokenWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a writer that provides a fast, non-cached, forward-only way of generating JSON data.
 */
class JTokenWriter extends \Newtonsoft\Json\JsonWriter
{
    /**
     * @var \Newtonsoft\Json\Linq\JToken
     * Gets the  at the writer's current position.
     */
    public $CurrentToken;

    /**
     * @var \Newtonsoft\Json\Linq\JToken
     * Gets the token being written.
     */
    public $Token;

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
     * @method void WriteValue(\System\TimeSpan $value)
     * @method void WriteValue(\System\Guid $value)
     * @method void WriteValue(\System\Uri $value)
     */
    /**
     * Flushes whatever is in the buffer to the underlying .
     * @return void
     */
    public function Flush() {}

    /**
     * Closes this writer. If  is set to true, the JSON is auto-completed.
     * @return void
     */
    public function Close() {}

    /**
     * Writes the beginning of a JSON object.
     * @return void
     */
    public function WriteStartObject() {}

    /**
     * Writes the beginning of a JSON array.
     * @return void
     */
    public function WriteStartArray() {}

    /**
     * Writes the start of a constructor with the given name.
     * @param string $name The name of the constructor.
     * @return void
     */
    public function WriteStartConstructor($name) {}

    /**
     * Writes the property name of a name/value pair on a JSON object.
     * @param string $name The name of the property.
     * @return void
     */
    public function WritePropertyName($name) {}

    /**
     * Writes a  value. An error will be raised if the value cannot be written as a single JSON token.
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
     * Writes raw JSON.
     * @param string $json The raw JSON to write.
     * @return void
     */
    public function WriteRaw($json) {}

    /**
     * Writes a comment /*...*∕ containing the specified text.
     * @param string $text Text to place inside the comment.
     * @return void
     */
    public function WriteComment($text) {}

}
