<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.AceEnumerator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides the ability to iterate through the access control entries (ACEs) in an access control list (ACL).
 */
class AceEnumerator implements \System\Collections\IEnumerator
{
    /**
     * @var \System\Security\AccessControl\GenericAce
     * Gets the current element in the  collection. This property gets the type-friendly version of the object.
     */
    public $Current;

    /**
     * Advances the enumerator to the next element of the  collection.
     * @return bool if the enumerator was successfully advanced to the next element;  if the enumerator has passed the end of the collection.
     */
    public function MoveNext() {}

    /**
     * Sets the enumerator to its initial position, which is before the first element in the  collection.
     * @return void
     */
    public function Reset() {}

    /**
     * @return \System\Object
     */
    public function get_Current() {}

}
