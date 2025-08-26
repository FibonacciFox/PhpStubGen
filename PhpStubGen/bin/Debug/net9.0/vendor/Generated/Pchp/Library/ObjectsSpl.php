<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.ObjectsSpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Container with SPL object functions. (they are listed as a part of SPL extensions)
 */
abstract class ObjectsSpl
{
    /**
     * Returns a  with keys and values being names of a given class's base classes.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \System\RuntimeTypeHandle $caller The caller of the method used in case  is NULL.
     * @param \Pchp\Core\PhpValue $classNameOrObject The object or class name to get base classes of.
     * @param bool $useAutoload True if autoloading should be used.
     * @return \Pchp\Core\PhpArray The  with base class names.
     */
    public static function class_parents($ctx, $caller, $classNameOrObject, $useAutoload = null) {}

    /**
     * This function returns an array with the names of the interfaces that the given class and its parents implement.
     * @param \Pchp\Core\Context $ctx
     * @param \System\RuntimeTypeHandle $caller
     * @param \Pchp\Core\PhpValue $classNameOrObject
     * @param bool $useAutoload
     * @return \Pchp\Core\PhpArray
     */
    public static function class_implements($ctx, $caller, $classNameOrObject, $useAutoload = null) {}

    /**
     * This function returns an array with the names of the traits that the given class uses. This does however not include any traits used by a parent class.
     * @param \Pchp\Core\Context $ctx
     * @param \System\RuntimeTypeHandle $caller
     * @param \Pchp\Core\PhpValue $classNameOrObject
     * @param bool $useAutoload
     * @return \Pchp\Core\PhpArray
     */
    public static function class_uses($ctx, $caller, $classNameOrObject, $useAutoload = null) {}

}
