<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Linq;

/**
 * Stub generated from .NET type Newtonsoft.Json.Linq.JTokenReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a reader that provides fast, non-cached, forward-only access to serialized JSON data.
 */
class JTokenReader extends \Newtonsoft\Json\JsonReader implements \Newtonsoft\Json\IJsonLineInfo
{
    /**
     * @var \Newtonsoft\Json\Linq\JToken
     * Gets the  at the reader's current position.
     */
    public $CurrentToken;

    /**
     * @var string
     * Gets the path of the current JSON token.
     */
    public $Path;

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
