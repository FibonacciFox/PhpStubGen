<?php
declare(strict_types=1);

namespace System\Text\Json;

/**
 * Stub generated from .NET type System.Text.Json.JsonElement.ObjectEnumerator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an enumerator for the properties of a JSON object.
 */
class ObjectEnumerator extends \System\ValueType
{
    /**
     * @var \System\Text\Json\JsonProperty
     * Gets the element in the collection at the current position of the enumerator.
     */
    public $Current;

    /**
     * Returns an enumerator that iterates the properties of an object.
     * @return \System\Text\Json\JsonElement\ObjectEnumerator An enumerator that can be used to iterate through the object.
     */
    public function GetEnumerator() {}

    /**
     * Releases the resources used by this  instance.
     * @return void
     */
    public function Dispose() {}

    /**
     * Sets the enumerator to its initial position, which is before the first element in the collection.
     * @return void
     */
    public function Reset() {}

    /**
     * Advances the enumerator to the next element of the collection.
     * @return bool if the enumerator was successfully advanced to the next element;  if the enumerator has passed the end of the collection.
     */
    public function MoveNext() {}

}
