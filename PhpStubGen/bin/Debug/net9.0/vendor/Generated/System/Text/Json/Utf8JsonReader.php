<?php
declare(strict_types=1);

namespace System\Text\Json;

/**
 * Stub generated from .NET type System.Text.Json.Utf8JsonReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a high-performance API for forward-only, read-only access to UTF-8 encoded JSON text.
 */
class Utf8JsonReader extends \System\ValueType
{
    /**
     * @var int
     * Gets the total number of bytes consumed so far by this instance of the .
     */
    public $BytesConsumed;

    /**
     * @var int
     * Gets the index that the last processed JSON token starts at (within the given UTF-8 encoded input text), skipping any white space.
     */
    public $TokenStartIndex;

    /**
     * @var int
     * Gets the depth of the current token.
     */
    public $CurrentDepth;

    /**
     * @var \System\Text\Json\JsonTokenType
     * Gets the type of the last processed JSON token in the UTF-8 encoded JSON text.
     */
    public $TokenType;

    /**
     * @var bool
     * Gets a value that indicates which Value property to use to get the token value.
     */
    public $HasValueSequence;

    /**
     * @var bool
     */
    public $ValueIsEscaped;

    /**
     * @var bool
     * Gets the mode of this instance of the  which indicates whether all the JSON data was provided or there is more data to come.
     */
    public $IsFinalBlock;

    /**
     * @var \System\SequencePosition
     * Gets the current  within the provided UTF-8 encoded input ReadOnlySequence<byte> or a default  if the  struct was constructed with a ReadOnlySpan<byte>.
     */
    public $Position;

    /**
     * @var \System\Text\Json\JsonReaderState
     * Gets the current  state to pass to a  constructor with more data.
     */
    public $CurrentState;

    /**
     * Reads the next JSON token from the input source.
     * @return bool if the token was read successfully; otherwise, .
     */
    public function Read() {}

    /**
     * Skips the children of the current JSON token.
     * @return void
     */
    public function Skip() {}

    /**
     * Tries to skip the children of the current JSON token.
     * @return bool if there was enough data for the children to be skipped successfully; otherwise, .
     */
    public function TrySkip() {}

    /**
     * Compares the string text to the unescaped JSON token value in the source and returns a value that indicates whether they match.
     * @param string $text The text to compare against.
     * @return bool if the JSON token value in the source matches the lookup text; otherwise, .
     */
    public function ValueTextEquals($text) {}

    /**
     * Reads the next JSON token value from the source, unescaped, and transcoded as a string.
     * @return string The token value parsed to a string, or  if  is .
     */
    public function GetString() {}

    /**
     * Parses the current JSON token value from the source as a comment, transcoded it as a .
     * @return string The comment that represents the current JSON token value.
     */
    public function GetComment() {}

    /**
     * Reads the next JSON token value from the source as a .
     * @return bool if the  is ;  if the  is .
     */
    public function GetBoolean() {}

    /**
     * Parses the current JSON token value from the source and decodes the Base64 encoded JSON string as a byte array.
     * @return array The byte array that represents the current JSON token value.
     */
    public function GetBytesFromBase64() {}

    /**
     * Parses the current JSON token value from the source as a .
     * @return int The value of the UTF-8 encoded token.
     */
    public function GetByte() {}

    /**
     * Parses the current JSON token value from the source as an .
     * @return int The UTF-8 encoded token value parsed to an .
     */
    public function GetSByte() {}

    /**
     * Parses the current JSON token value from the source as a .
     * @return int The UTF-8 encoded token value parsed to an .
     */
    public function GetInt16() {}

    /**
     * Reads the next JSON token value from the source and parses it to an .
     * @return int The UTF-8 encoded token value parsed to an .
     */
    public function GetInt32() {}

    /**
     * Reads the next JSON token value from the source and parses it to an .
     * @return int The UTF-8 encoded token value parsed to an .
     */
    public function GetInt64() {}

    /**
     * Parses the current JSON token value from the source as a .
     * @return int The UTF-8 encoded token value parsed to a .
     */
    public function GetUInt16() {}

    /**
     * Reads the next JSON token value from the source and parses it to a .
     * @return int The UTF-8 encoded token value parsed to a .
     */
    public function GetUInt32() {}

    /**
     * Reads the next JSON token value from the source and parses it to a .
     * @return int The UTF-8 encoded token value parsed to a .
     */
    public function GetUInt64() {}

    /**
     * Reads the next JSON token value from the source and parses it to a .
     * @return float The UTF-8 encoded token value parsed to a .
     */
    public function GetSingle() {}

    /**
     * Reads the next JSON token value from the source and parses it to a .
     * @return float The UTF-8 encoded token value parsed to a .
     */
    public function GetDouble() {}

    /**
     * Reads the next JSON token value from the source and parses it to a .
     * @return float The UTF-8 encoded token value parsed to a .
     */
    public function GetDecimal() {}

    /**
     * Reads the next JSON token value from the source and parses it to a .
     * @return \System\DateTime The date and time value, if the entire UTF-8 encoded token value can be successfully parsed.
     */
    public function GetDateTime() {}

    /**
     * Reads the next JSON token value from the source and parses it to a .
     * @return \System\DateTimeOffset The date and time offset, if the entire UTF-8 encoded token value can be successfully parsed.
     */
    public function GetDateTimeOffset() {}

    /**
     * Reads the next JSON token value from the source and parses it to a .
     * @return \System\Guid The GUID value, if the entire UTF-8 encoded token value can be successfully parsed.
     */
    public function GetGuid() {}

}
