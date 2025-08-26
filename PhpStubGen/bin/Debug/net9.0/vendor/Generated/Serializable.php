<?php
declare(strict_types=1);

/**
 * Stub generated from .NET type Serializable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Interface for customized serializing.
 */
interface Serializable
{
    /**
     * Should return the string representation of the object.
     * @return \Pchp\Core\PhpString Returns the string representation of the object or NULL
     */
    public function serialize();

    /**
     * Called during unserialization of the object.
     * @param \Pchp\Core\PhpString $serialized The string representation of the object.
     * @return void
     */
    public function unserialize($serialized);

}
