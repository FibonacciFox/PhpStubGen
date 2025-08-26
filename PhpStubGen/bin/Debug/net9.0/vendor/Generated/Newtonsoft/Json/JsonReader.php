<?php
declare(strict_types=1);

namespace Newtonsoft\Json;

/**
 * Stub generated from .NET type Newtonsoft.Json.JsonReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a reader that provides fast, non-cached, forward-only access to serialized JSON data.
 */
abstract class JsonReader implements \System\IAsyncDisposable, \System\IDisposable
{
    /**
     * @var bool
     * Gets or sets a value indicating whether the source should be closed when this reader is closed.
     */
    public $CloseInput;

    /**
     * @var bool
     * Gets or sets a value indicating whether multiple pieces of JSON content can be read from a continuous stream without erroring.
     */
    public $SupportMultipleContent;

    /**
     * @var \System\Char
     * Gets the quotation mark character used to enclose the value of a string.
     */
    public $QuoteChar;

    /**
     * @var \Newtonsoft\Json\DateTimeZoneHandling
     * Gets or sets how  time zones are handled when reading JSON.
     */
    public $DateTimeZoneHandling;

    /**
     * @var \Newtonsoft\Json\DateParseHandling
     * Gets or sets how date formatted strings, e.g. "\/Date(1198908717056)\/" and "2012-03-21T05:40Z", are parsed when reading JSON.
     */
    public $DateParseHandling;

    /**
     * @var \Newtonsoft\Json\FloatParseHandling
     * Gets or sets how floating point numbers, e.g. 1.0 and 9.9, are parsed when reading JSON text.
     */
    public $FloatParseHandling;

    /**
     * @var string
     * Gets or sets how custom date formatted strings are parsed when reading JSON.
     */
    public $DateFormatString;

    /**
     * @var \Newtonsoft\Json\JsonToken
     * Gets the type of the current JSON token.
     */
    public $TokenType;

    /**
     * @var \System\Object
     * Gets the text value of the current JSON token.
     */
    public $Value;

    /**
     * @var \System\Type
     * Gets the .NET type for the current JSON token.
     */
    public $ValueType;

    /**
     * @var int
     * Gets the depth of the current token in the JSON document.
     */
    public $Depth;

    /**
     * @var string
     * Gets the path of the current JSON token.
     */
    public $Path;

    /**
     * @var \System\Globalization\CultureInfo
     * Gets or sets the culture used when reading JSON. Defaults to .
     */
    public $Culture;

    /**
     * Asynchronously skips the children of the current token.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous operation.
     */
    public function SkipAsync($cancellationToken = null) {}

    /**
     * Reads the next JSON token from the source.
     * @return bool true if the next token was read successfully; false if there are no more tokens to read.
     */
    public function Read() {}

    /**
     * Reads the next JSON token from the source as a .
     * @return string A . This method will return null at the end of an array.
     */
    public function ReadAsString() {}

    /**
     * Reads the next JSON token from the source as a [].
     * @return array A [] or null if the next JSON token is null. This method will return null at the end of an array.
     */
    public function ReadAsBytes() {}

    /**
     * Skips the children of the current token.
     * @return void
     */
    public function Skip() {}

    /**
     * Changes the reader's state to . If  is set to true, the source is also closed.
     * @return void
     */
    public function Close() {}

    /**
     * @return \System\Threading\Tasks\ValueTask
     */
    public function DisposeAsync() {}

    /**
     * @return void
     */
    public function Dispose() {}

}
