<?php
declare(strict_types=1);

namespace Newtonsoft\Json;

/**
 * Stub generated from .NET type Newtonsoft.Json.JsonValidatingReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a reader that provides  validation.  JSON Schema validation has been moved to its own package. See https://www.newtonsoft.com/jsonschema for more details.
 */
class JsonValidatingReader extends \Newtonsoft\Json\JsonReader implements \Newtonsoft\Json\IJsonLineInfo
{
    /**
     * @var \System\Object
     * Gets the text value of the current JSON token.
     */
    public $Value;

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
     * @var \System\Char
     * Gets the quotation mark character used to enclose the value of a string.
     */
    public $QuoteChar;

    /**
     * @var \Newtonsoft\Json\JsonToken
     * Gets the type of the current JSON token.
     */
    public $TokenType;

    /**
     * @var \System\Type
     * Gets the .NET type for the current JSON token.
     */
    public $ValueType;

    /**
     * @var \Newtonsoft\Json\Schema\JsonSchema
     * Gets or sets the schema.
     */
    public $Schema;

    /**
     * @var \Newtonsoft\Json\JsonReader
     * Gets the  used to construct this .
     */
    public $Reader;

    /**
     * @var \Pchp\Core\ClrEvent
     * Sets an event handler for receiving schema validation errors.
     * Use: $hook = $this->ValidationEventHandler->add(callable $callback);
     */
    public $ValidationEventHandler;

    /**
     * Changes the reader's state to . If  is set to true, the underlying  is also closed.
     * @return void
     */
    public function Close() {}

    /**
     * Reads the next JSON token from the underlying  as a [].
     * @return array A [] or null if the next JSON token is null.
     */
    public function ReadAsBytes() {}

    /**
     * Reads the next JSON token from the underlying  as a .
     * @return string A . This method will return null at the end of an array.
     */
    public function ReadAsString() {}

    /**
     * Reads the next JSON token from the underlying .
     * @return bool true if the next token was read successfully; false if there are no more tokens to read.
     */
    public function Read() {}

    /**
     * Gets a value indicating whether the class can return line information.
     * @return bool true if  and  can be provided; otherwise, false.
     */
    public function HasLineInfo() {}

    /**
     * @return int
     */
    public function get_LineNumber() {}

    /**
     * @return int
     */
    public function get_LinePosition() {}

}
