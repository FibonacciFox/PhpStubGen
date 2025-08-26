<?php
declare(strict_types=1);

namespace System\Text\Json;

/**
 * Stub generated from .NET type System.Text.Json.Utf8JsonWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a high-performance API for forward-only, non-cached writing of UTF-8 encoded JSON text.
 */
class Utf8JsonWriter implements \System\IDisposable, \System\IAsyncDisposable
{
    /**
     * @var int
     * Gets the number of bytes written by the  so far that have not yet been flushed to the output and committed.
     */
    public $BytesPending;

    /**
     * @var int
     * Gets the total number of bytes committed to the output by the current instance so far.
     */
    public $BytesCommitted;

    /**
     * @var \System\Text\Json\JsonWriterOptions
     * Gets the custom behavior when writing JSON using this instance, which indicates whether to format the output while writing, whether to skip structural JSON validation, and which characters to escape.
     */
    public $Options;

    /**
     * @var int
     * Gets the depth of the current token.
     */
    public $CurrentDepth;

    /**
     * @method void Reset(\System\IO\Stream $utf8Json)
     * @method void WriteStartArray(\System\Text\Json\JsonEncodedText $propertyName)
     * @method void WriteStartArray(string $propertyName)
     * @method void WriteStartObject(\System\Text\Json\JsonEncodedText $propertyName)
     * @method void WriteStartObject(string $propertyName)
     * @method void WriteString(string $propertyName, \System\DateTime $value)
     * @method void WriteString(\System\Text\Json\JsonEncodedText $propertyName, \System\DateTimeOffset $value)
     * @method void WriteString(string $propertyName, \System\DateTimeOffset $value)
     * @method void WriteString(\System\Text\Json\JsonEncodedText $propertyName, \System\Guid $value)
     * @method void WriteString(string $propertyName, \System\Guid $value)
     * @method void WriteString(\System\Text\Json\JsonEncodedText $propertyName, \System\Text\Json\JsonEncodedText $value)
     * @method void WriteString(string $propertyName, \System\Text\Json\JsonEncodedText $value)
     * @method void WriteString(string $propertyName, string $value)
     * @method void WriteString(\System\Text\Json\JsonEncodedText $propertyName, string $value)
     * @method void WriteNumber(string $propertyName, float $value)
     * @method void WriteNumber(\System\Text\Json\JsonEncodedText $propertyName, float $value)
     * @method void WriteNumber(string $propertyName, float $value)
     * @method void WriteNumber(\System\Text\Json\JsonEncodedText $propertyName, float $value)
     * @method void WriteNumber(string $propertyName, float $value)
     * @method void WriteNumber(\System\Text\Json\JsonEncodedText $propertyName, int $value)
     * @method void WriteNumber(string $propertyName, int $value)
     * @method void WriteNumber(\System\Text\Json\JsonEncodedText $propertyName, int $value)
     * @method void WriteNumber(string $propertyName, int $value)
     * @method void WriteNumber(\System\Text\Json\JsonEncodedText $propertyName, int $value)
     * @method void WriteNumber(string $propertyName, int $value)
     * @method void WriteNumber(\System\Text\Json\JsonEncodedText $propertyName, int $value)
     * @method void WriteNumber(string $propertyName, int $value)
     * @method void WriteNull(string $propertyName)
     * @method void WriteBoolean(string $propertyName, bool $value)
     * @method void WritePropertyName(string $propertyName)
     * @method void WriteStringValue(\System\DateTimeOffset $value)
     * @method void WriteStringValue(\System\Guid $value)
     * @method void WriteStringValue(\System\Text\Json\JsonEncodedText $value)
     * @method void WriteStringValue(string $value)
     * @method void WriteNumberValue(float $value)
     * @method void WriteNumberValue(float $value)
     * @method void WriteNumberValue(int $value)
     * @method void WriteNumberValue(int $value)
     * @method void WriteNumberValue(int $value)
     * @method void WriteNumberValue(int $value)
     */
    /**
     * Resets the internal state of this instance so that it can be reused.
     * @return void
     */
    public function Reset() {}

    /**
     * Commits the JSON text written so far, which makes it visible to the output destination.
     * @return void
     */
    public function Flush() {}

    /**
     * Commits any leftover JSON text that has not yet been flushed and releases all resources used by the current instance.
     * @return void
     */
    public function Dispose() {}

    /**
     * Asynchronously commits any leftover JSON text that has not yet been flushed and releases all resources used by the current instance.
     * @return \System\Threading\Tasks\ValueTask A task representing the asynchronous dispose operation.
     */
    public function DisposeAsync() {}

    /**
     * Asynchronously commits the JSON text written so far, which makes it visible to the output destination.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A task representing the asynchronous flush operation.
     */
    public function FlushAsync($cancellationToken = null) {}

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
     * Writes the end of a JSON array.
     * @return void
     */
    public function WriteEndArray() {}

    /**
     * Writes the end of a JSON object.
     * @return void
     */
    public function WriteEndObject() {}

    /**
     * Writes the pre-encoded property name and  value (as a JSON string) as part of a name/value pair of a JSON object.
     * @param \System\Text\Json\JsonEncodedText $propertyName The JSON encoded property name of the JSON object to be transcoded and written as UTF-8.
     * @param \System\DateTime $value The value to be written as a JSON string as part of the name/value pair.
     * @return void
     */
    public function WriteString($propertyName, $value) {}

    /**
     * Writes the pre-encoded property name and  value (as a JSON number) as part of a name/value pair of a JSON object.
     * @param \System\Text\Json\JsonEncodedText $propertyName The JSON encoded property name of the JSON object to be transcoded and written as UTF-8.
     * @param float $value The value to be written as a JSON number as part of the name/value pair.
     * @return void
     */
    public function WriteNumber($propertyName, $value) {}

    /**
     * Writes the pre-encoded property name and the JSON literal null as part of a name/value pair of a JSON object.
     * @param \System\Text\Json\JsonEncodedText $propertyName The JSON encoded property name of the JSON object to be transcoded and written as UTF-8.
     * @return void
     */
    public function WriteNull($propertyName) {}

    /**
     * Writes the pre-encoded property name and  value (as a JSON literal true or false) as part of a name/value pair of a JSON object.
     * @param \System\Text\Json\JsonEncodedText $propertyName The JSON encoded property name of the JSON object to be transcoded and written as UTF-8.
     * @param bool $value The value to be written as a JSON literal true or false as part of the name/value pair.
     * @return void
     */
    public function WriteBoolean($propertyName, $value) {}

    /**
     * Writes the pre-encoded property name (as a JSON string) as the first part of a name/value pair of a JSON object.
     * @param \System\Text\Json\JsonEncodedText $propertyName The JSON encoded property name of the JSON object to be transcoded and written as UTF-8.
     * @return void
     */
    public function WritePropertyName($propertyName) {}

    /**
     * Writes a string text value as a JSON comment.
     * @param string $value The UTF-16 encoded value to be written as a UTF-8 transcoded JSON comment within /*..*∕.
     * @return void
     */
    public function WriteCommentValue($value) {}

    /**
     * Writes a  value (as a JSON string) as an element of a JSON array.
     * @param \System\DateTime $value The value to be written as a JSON string as an element of a JSON array.
     * @return void
     */
    public function WriteStringValue($value) {}

    /**
     * Writes a  value (as a JSON number) as an element of a JSON array.
     * @param float $value The value to be written as a JSON number as an element of a JSON array.
     * @return void
     */
    public function WriteNumberValue($value) {}

    /**
     * Writes the JSON literal null as an element of a JSON array.
     * @return void
     */
    public function WriteNullValue() {}

    /**
     * Writes a  value (as a JSON literal true or false) as an element of a JSON array.
     * @param bool $value The value to be written as a JSON literal true or false as an element of a JSON array.
     * @return void
     */
    public function WriteBooleanValue($value) {}

    /**
     * @param string $json
     * @param bool $skipInputValidation
     * @return void
     */
    public function WriteRawValue($json, $skipInputValidation = null) {}

}
