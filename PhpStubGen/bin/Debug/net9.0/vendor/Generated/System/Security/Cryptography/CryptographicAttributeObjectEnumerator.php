<?php
declare(strict_types=1);

namespace System\Security\Cryptography;

/**
 * Stub generated from .NET type System.Security.Cryptography.CryptographicAttributeObjectEnumerator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides enumeration functionality for the  collection. This class cannot be inherited.
 */
class CryptographicAttributeObjectEnumerator implements \System\Collections\IEnumerator
{
    /**
     * @var \System\Security\Cryptography\CryptographicAttributeObject
     * Gets the current  object from the  collection.
     */
    public $Current;

    /**
     * Advances the enumeration to the next  object in the  collection.
     * @return bool if the enumeration successfully moved to the next  object;  if the enumerator is at the end of the enumeration.
     */
    public function MoveNext() {}

    /**
     * Resets the enumeration to the first  object in the  collection.
     * @return void
     */
    public function Reset() {}

    /**
     * @return \System\Object
     */
    public function get_Current() {}

}
