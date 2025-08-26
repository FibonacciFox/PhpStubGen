<?php
declare(strict_types=1);

namespace Newtonsoft\Json;

/**
 * Stub generated from .NET type Newtonsoft.Json.JsonTextReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a reader that provides fast, non-cached, forward-only access to JSON text data.
 */
class JsonTextReader extends \Newtonsoft\Json\JsonReader implements \Newtonsoft\Json\IJsonLineInfo
{
    /**
     * @var \Newtonsoft\Json\JsonNameTable
     * Gets or sets the reader's property name table.
     */
    public $PropertyNameTable;

    /**
     * @var int
     * Gets the current line number.
     */
    public $LineNumber;

    /**
     * @var int
     * Gets the current line position.
     */
    public $LinePosition;

    /**
     * Reads the next JSON token from the underlying .
     * @return bool true if the next token was read successfully; false if there are no more tokens to read.
     */
    public function Read() {}

    /**
     * Reads the next JSON token from the underlying  as a .
     * @return string A . This method will return null at the end of an array.
     */
    public function ReadAsString() {}

    /**
     * Reads the next JSON token from the underlying  as a [].
     * @return array A [] or null if the next JSON token is null. This method will return null at the end of an array.
     */
    public function ReadAsBytes() {}

    /**
     * Changes the reader's state to . If  is set to true, the underlying  is also closed.
     * @return void
     */
    public function Close() {}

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
