<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.WeakReference
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Weak references allow to retain a reference to an object which does not prevent the object from being garbage collected.
 */
class WeakReference
{
    /**
     * Create a weak reference
     * @param \System\Object $referent
     * @return \Pchp\Library\WeakReference
     */
    public static function create($referent) {}

    /**
     * Gets a weakly referenced object. If the object has already been garbage collected, NULL is returned.
     * @return \System\Object
     */
    public function get() {}

}
