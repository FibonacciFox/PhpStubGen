<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.RecipientInfoEnumerator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  class provides enumeration functionality for the  collection.  implements the  interface.
 */
class RecipientInfoEnumerator implements \System\Collections\IEnumerator
{
    /**
     * @var \System\Security\Cryptography\Pkcs\RecipientInfo
     * The  property retrieves the current  object from the  collection.
     */
    public $Current;

    /**
     * The  method advances the enumeration to the next  object in the  collection.
     * @return bool This method returns a bool that specifies whether the enumeration successfully advanced. If the enumeration successfully moved to the next  object, the method returns . If the enumeration moved past the last item in the enumeration, it returns .
     */
    public function MoveNext() {}

    /**
     * The  method resets the enumeration to the first  object in the  collection.
     * @return void
     */
    public function Reset() {}

    /**
     * @return \System\Object
     */
    public function get_Current() {}

}
