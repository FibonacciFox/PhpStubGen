<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Bson;

/**
 * Stub generated from .NET type Newtonsoft.Json.Bson.BsonReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a reader that provides fast, non-cached, forward-only access to serialized BSON data.
 */
class BsonReader extends \Newtonsoft\Json\JsonReader
{
    /**
     * @var bool
     * Gets or sets a value indicating whether binary data reading should be compatible with incorrect Json.NET 3.5 written binary.
     */
    public $JsonNet35BinaryCompatibility;

    /**
     * @var bool
     * Gets or sets a value indicating whether the root object will be read as a JSON array.
     */
    public $ReadRootValueAsArray;

    /**
     * @var \System\DateTimeKind
     * Gets or sets the  used when reading  values from BSON.
     */
    public $DateTimeKindHandling;

    /**
     * Reads the next JSON token from the underlying .
     * @return bool true if the next token was read successfully; false if there are no more tokens to read.
     */
    public function Read() {}

    /**
     * Changes the reader's state to . If  is set to true, the underlying  is also closed.
     * @return void
     */
    public function Close() {}

}
