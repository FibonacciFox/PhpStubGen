<?php
declare(strict_types=1);

namespace Newtonsoft\Json;

/**
 * Stub generated from .NET type Newtonsoft.Json.JsonWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a writer that provides a fast, non-cached, forward-only way of generating JSON data.
 */
abstract class JsonWriter implements \System\IAsyncDisposable, \System\IDisposable
{
    /**
     * @var bool
     * Gets or sets a value indicating whether the destination should be closed when this writer is closed.
     */
    public $CloseOutput;

    /**
     * @var bool
     * Gets or sets a value indicating whether the JSON should be auto-completed when this writer is closed.
     */
    public $AutoCompleteOnClose;

    /**
     * @var \Newtonsoft\Json\WriteState
     * Gets the state of the writer.
     */
    public $WriteState;

    /**
     * @var string
     * Gets the path of the writer.
     */
    public $Path;

    /**
     * @var \Newtonsoft\Json\Formatting
     * Gets or sets a value indicating how JSON text output should be formatted.
     */
    public $Formatting;

    /**
     * @var \Newtonsoft\Json\DateFormatHandling
     * Gets or sets how dates are written to JSON text.
     */
    public $DateFormatHandling;

    /**
     * @var \Newtonsoft\Json\DateTimeZoneHandling
     * Gets or sets how  time zones are handled when writing JSON text.
     */
    public $DateTimeZoneHandling;

    /**
     * @var \Newtonsoft\Json\StringEscapeHandling
     * Gets or sets how strings are escaped when writing JSON text.
     */
    public $StringEscapeHandling;

    /**
     * @var \Newtonsoft\Json\FloatFormatHandling
     * Gets or sets how special floating point numbers, e.g. , and , are written to JSON text.
     */
    public $FloatFormatHandling;

    /**
     * @var string
     * Gets or sets how  and  values are formatted when writing JSON text.
     */
    public $DateFormatString;

    /**
     * @var \System\Globalization\CultureInfo
     * Gets or sets the culture used when writing JSON. Defaults to .
     */
    public $Culture;

    /**
     * @method \System\Threading\Tasks\Task WritePropertyNameAsync(string $name, bool $escape, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteTokenAsync(\Newtonsoft\Json\JsonReader $reader, bool $writeChildren, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteTokenAsync(\Newtonsoft\Json\JsonToken $token, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteTokenAsync(\Newtonsoft\Json\JsonToken $token, \System\Object $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(int $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(array $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(\System\Char $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(\System\DateTime $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(\System\DateTimeOffset $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(float $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(float $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(float $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(\System\Guid $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(int $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(int $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(\System\Object $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(int $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(int $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(string $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(\System\TimeSpan $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(int $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(int $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(\System\Uri $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteValueAsync(int $value, \System\Threading\CancellationToken $cancellationToken)
     * @method void WritePropertyName(string $name, bool $escape)
     * @method void WriteToken(\Newtonsoft\Json\JsonReader $reader, bool $writeChildren)
     * @method void WriteToken(\Newtonsoft\Json\JsonToken $token, \System\Object $value)
     * @method void WriteToken(\Newtonsoft\Json\JsonToken $token)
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
     * @method void WriteValue(\System\Guid $value)
     * @method void WriteValue(\System\TimeSpan $value)
     * @method void WriteValue(array $value)
     * @method void WriteValue(\System\Uri $value)
     * @method void WriteValue(\System\Object $value)
     */
    /**
     * Asynchronously closes this writer. If  is set to true, the destination is also closed.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function CloseAsync($cancellationToken = null) {}

    /**
     * Asynchronously flushes whatever is in the buffer to the destination and also flushes the destination.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function FlushAsync($cancellationToken = null) {}

    /**
     * Asynchronously writes raw JSON without changing the writer's state.
     * @param string $json The raw JSON to write.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteRawAsync($json, $cancellationToken = null) {}

    /**
     * Asynchronously writes the end of the current JSON object or array.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteEndAsync($cancellationToken = null) {}

    /**
     * Asynchronously writes the end of an array.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteEndArrayAsync($cancellationToken = null) {}

    /**
     * Asynchronously writes the end of a constructor.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteEndConstructorAsync($cancellationToken = null) {}

    /**
     * Asynchronously writes the end of a JSON object.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteEndObjectAsync($cancellationToken = null) {}

    /**
     * Asynchronously writes a null value.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteNullAsync($cancellationToken = null) {}

    /**
     * Asynchronously writes the property name of a name/value pair of a JSON object.
     * @param string $name The name of the property.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WritePropertyNameAsync($name, $cancellationToken = null) {}

    /**
     * Asynchronously writes the beginning of a JSON array.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteStartArrayAsync($cancellationToken = null) {}

    /**
     * Asynchronously writes a comment /*...*∕ containing the specified text.
     * @param string $text Text to place inside the comment.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteCommentAsync($text, $cancellationToken = null) {}

    /**
     * Asynchronously writes raw JSON where a value is expected and updates the writer's state.
     * @param string $json The raw JSON to write.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteRawValueAsync($json, $cancellationToken = null) {}

    /**
     * Asynchronously writes the start of a constructor with the given name.
     * @param string $name The name of the constructor.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteStartConstructorAsync($name, $cancellationToken = null) {}

    /**
     * Asynchronously writes the beginning of a JSON object.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteStartObjectAsync($cancellationToken = null) {}

    /**
     * Asynchronously writes the current  token.
     * @param \Newtonsoft\Json\JsonReader $reader The  to read the token from.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteTokenAsync($reader, $cancellationToken = null) {}

    /**
     * Asynchronously writes a  of  value.
     * @param bool $value The  of  value to write.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteValueAsync($value, $cancellationToken = null) {}

    /**
     * Asynchronously writes an undefined value.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteUndefinedAsync($cancellationToken = null) {}

    /**
     * Asynchronously writes the given white space.
     * @param string $ws The string of white space characters.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteWhitespaceAsync($ws, $cancellationToken = null) {}

    /**
     * Flushes whatever is in the buffer to the destination and also flushes the destination.
     * @return void
     */
    public function Flush() {}

    /**
     * Closes this writer. If  is set to true, the destination is also closed. If  is set to true, the JSON is auto-completed.
     * @return void
     */
    public function Close() {}

    /**
     * Writes the beginning of a JSON object.
     * @return void
     */
    public function WriteStartObject() {}

    /**
     * Writes the end of a JSON object.
     * @return void
     */
    public function WriteEndObject() {}

    /**
     * Writes the beginning of a JSON array.
     * @return void
     */
    public function WriteStartArray() {}

    /**
     * Writes the end of an array.
     * @return void
     */
    public function WriteEndArray() {}

    /**
     * Writes the start of a constructor with the given name.
     * @param string $name The name of the constructor.
     * @return void
     */
    public function WriteStartConstructor($name) {}

    /**
     * Writes the end constructor.
     * @return void
     */
    public function WriteEndConstructor() {}

    /**
     * Writes the property name of a name/value pair of a JSON object.
     * @param string $name The name of the property.
     * @return void
     */
    public function WritePropertyName($name) {}

    /**
     * Writes the end of the current JSON object or array.
     * @return void
     */
    public function WriteEnd() {}

    /**
     * Writes the current  token and its children.
     * @param \Newtonsoft\Json\JsonReader $reader The  to read the token from.
     * @return void
     */
    public function WriteToken($reader) {}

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
     * Writes raw JSON without changing the writer's state.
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
     * Writes a  value.
     * @param string $value The  value to write.
     * @return void
     */
    public function WriteValue($value) {}

    /**
     * Writes a comment /*...*∕ containing the specified text.
     * @param string $text Text to place inside the comment.
     * @return void
     */
    public function WriteComment($text) {}

    /**
     * Writes the given white space.
     * @param string $ws The string of white space characters.
     * @return void
     */
    public function WriteWhitespace($ws) {}

    /**
     * @return \System\Threading\Tasks\ValueTask
     */
    public function DisposeAsync() {}

    /**
     * @return void
     */
    public function Dispose() {}

}
