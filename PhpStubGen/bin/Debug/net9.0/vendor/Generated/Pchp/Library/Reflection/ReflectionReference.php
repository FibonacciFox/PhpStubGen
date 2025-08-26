<?php
declare(strict_types=1);

namespace Pchp\Library\Reflection;

/**
 * Stub generated from .NET type Pchp.Library.Reflection.ReflectionReference
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Helper class that resolves a unique ID for aliased values.
 */
class ReflectionReference
{
    /**
     * Returns  if array element is a reference, null otherwise.
     * @param \Pchp\Core\PhpArray $array
     * @param \Pchp\Core\IntStringKey $key
     * @return \Pchp\Library\Reflection\ReflectionReference
     */
    public static function fromArrayElement($array, $key) {}

    /**
     * Returns unique identifier for the reference.
     * @return int
     */
    public function getId() {}

}
