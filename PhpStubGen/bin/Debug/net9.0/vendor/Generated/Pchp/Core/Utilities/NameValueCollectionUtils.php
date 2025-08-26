<?php
declare(strict_types=1);

namespace Pchp\Core\Utilities;

/**
 * Stub generated from .NET type Pchp.Core.Utilities.NameValueCollectionUtils
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class NameValueCollectionUtils
{
    /**
     * @method void EnsureItemArray(\Pchp\Core\PhpArray $array, \Pchp\Core\IntStringKey $item, \Pchp\Core\IntStringKey $key, \Pchp\Core\PhpValue $value)
     */
    /**
     * Fixes top level variable name to not contain spaces and dots (as it is in PHP);
     * @param string $name
     * @return string
     */
    public static function EncodeTopLevelName($name) {}

    /**
     * @param \Pchp\Core\PhpArray $array
     * @param \Pchp\Core\IntStringKey $key
     * @return \Pchp\Core\PhpArray
     */
    public static function EnsureItemArray($array, $key) {}

    /**
     * Adds a variable to auto-global array. Duplicit entries are collected into a sub-array item. The routine respects [subkey] notation to build a hierarchy of sub-arrays.
     * @param \Pchp\Core\PhpArray $array The array.
     * @param string $name A unparsed name of variable.
     * @param \Pchp\Core\PhpValue $value A value to be added.
     * @param string $subname A name of intermediate array inserted before the value.
     * @param bool $rawname If set, the array keys are not sanitized. By default, characters '.' and ' ' are replaced with '_'.
     * @return void
     */
    public static function AddVariable($array, $name, $value, $subname = null, $rawname = null) {}

}
