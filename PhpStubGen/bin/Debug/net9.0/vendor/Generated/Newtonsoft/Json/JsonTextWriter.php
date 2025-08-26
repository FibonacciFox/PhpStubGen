<?php
declare(strict_types=1);

namespace Newtonsoft\Json;

/**
 * Stub generated from .NET type Newtonsoft.Json.JsonTextWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a writer that provides a fast, non-cached, forward-only way of generating JSON data.
 */
class JsonTextWriter extends \Newtonsoft\Json\JsonWriter
{
    /**
     * @var int
     * Gets or sets how many s to write for each level in the hierarchy when  is set to .
     */
    public $Indentation;

    /**
     * @var \System\Char
     * Gets or sets which character to use to quote attribute values.
     */
    public $QuoteChar;

    /**
     * @var \System\Char
     * Gets or sets which character to use for indenting when  is set to .
     */
    public $IndentChar;

    /**
     * @var bool
     * Gets or sets a value indicating whether object names will be surrounded with quotes.
     */
    public $QuoteName;

    /**
     * @method \System\Threading\Tasks\Task WritePropertyNameAsync(string $name, bool $escape, \System\Threading\CancellationToken $cancellationToken)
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
     * @method void WriteValue(array $value)
     * @method void WriteValue(\System\DateTimeOffset $value)
     * @method void WriteValue(\System\Guid $value)
     * @method void WriteValue(\System\TimeSpan $value)
     * @method void WriteValue(\System\Uri $value)
     */
    /**
     * Asynchronously flushes whatever is in the buffer to the destination and also flushes the destination.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function FlushAsync($cancellationToken = null) {}

    /**
     * Asynchronously closes this writer. If  is set to true, the destination is also closed.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function CloseAsync($cancellationToken = null) {}

    /**
     * Asynchronously writes the end of the current JSON object or array.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteEndAsync($cancellationToken = null) {}

    /**
     * Asynchronously writes raw JSON without changing the writer's state.
     * @param string $json The raw JSON to write.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteRawAsync($json, $cancellationToken = null) {}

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
     * Asynchronously writes the beginning of a JSON object.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteStartObjectAsync($cancellationToken = null) {}

    /**
     * Asynchronously writes the start of a constructor with the given name.
     * @param string $name The name of the constructor.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteStartConstructorAsync($name, $cancellationToken = null) {}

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
     * Asynchronously writes a  of  value.
     * @param bool $value The  of  value to write.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteValueAsync($value, $cancellationToken = null) {}

    /**
     * Asynchronously writes a comment /*...*∕ containing the specified text.
     * @param string $text Text to place inside the comment.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteCommentAsync($text, $cancellationToken = null) {}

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
     * Asynchronously writes raw JSON where a value is expected and updates the writer's state.
     * @param string $json The raw JSON to write.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function WriteRawValueAsync($json, $cancellationToken = null) {}

    /**
     * Flushes whatever is in the buffer to the underlying  and also flushes the underlying .
     * @return void
     */
    public function Flush() {}

    /**
     * Closes this writer. If  is set to true, the underlying  is also closed. If  is set to true, the JSON is auto-completed.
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

    /**
     * Writes the given white space.
     * @param string $ws The string of white space characters.
     * @return void
     */
    public function WriteWhitespace($ws) {}

}
