<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.IReferenceResolver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Used to resolve references when serializing and deserializing JSON by the .
 */
interface IReferenceResolver
{
    /**
     * Resolves a reference to its object.
     * @param \System\Object $context The serialization context.
     * @param string $reference The reference to resolve.
     * @return \System\Object The object that was resolved from the reference.
     */
    public function ResolveReference($context, $reference);

    /**
     * Gets the reference for the specified object.
     * @param \System\Object $context The serialization context.
     * @param \System\Object $value The object to get a reference for.
     * @return string The reference to the object.
     */
    public function GetReference($context, $value);

    /**
     * Determines whether the specified object is referenced.
     * @param \System\Object $context The serialization context.
     * @param \System\Object $value The object to test for a reference.
     * @return bool true if the specified object is referenced; otherwise, false.
     */
    public function IsReferenced($context, $value);

    /**
     * Adds a reference to the specified object.
     * @param \System\Object $context The serialization context.
     * @param string $reference The reference.
     * @param \System\Object $value The object to reference.
     * @return void
     */
    public function AddReference($context, $reference, $value);

}
