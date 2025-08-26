<?php
declare(strict_types=1);

/**
 * Stub generated from .NET type JsonSerializable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Objects implementing JsonSerializable can customize their JSON representation when encoded with .
 */
interface JsonSerializable
{
    /**
     * Serializes the object to a value that can be serialized natively by .
     * @return \Pchp\Core\PhpValue Returns data which can be serialized by , which is a value of any type other than a resource.
     */
    public function jsonSerialize();

}
