<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.ApplicationTrustEnumerator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the enumerator for  objects in the  collection.
 */
class ApplicationTrustEnumerator implements \System\Collections\IEnumerator
{
    /**
     * @var \System\Security\Policy\ApplicationTrust
     * Gets the current  object in the  collection.
     */
    public $Current;

    /**
     * Moves to the next element in the  collection.
     * @return bool if the enumerator was successfully advanced to the next element;  if the enumerator has passed the end of the collection.
     */
    public function MoveNext() {}

    /**
     * Resets the enumerator to the beginning of the  collection.
     * @return void
     */
    public function Reset() {}

    /**
     * @return \System\Object
     */
    public function get_Current() {}

}
