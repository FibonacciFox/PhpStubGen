<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.PhpSerialization.Serializer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Abstract serializer providing extension points for PHP value serialization and deserialization.
 */
abstract class Serializer
{
    /**
     * @var string
     * Gets the serializer name.
     */
    public $Name;

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * Serializes a graph of connected objects to a string (unicode or binary) using a given formatter.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpValue $variable The variable to serialize.
     * @param \System\RuntimeTypeHandle $caller Caller's class context.
     * @return \Pchp\Core\PhpString The serialized representation of the  or a null reference on error.
     */
    public function Serialize($ctx, $variable, $caller) {}

    /**
     * Deserializes a graph of connected object from a byte array using a given formatter.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpString $data The string to deserialize the graph from.
     * @param \System\RuntimeTypeHandle $caller Caller's class context.
     * @return \Pchp\Core\PhpValue The deserialized object graph or false on error.
     */
    public function Deserialize($ctx, $data, $caller) {}

}
