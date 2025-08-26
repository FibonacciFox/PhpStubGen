<?php
declare(strict_types=1);

namespace Pchp\Core\Utilities;

/**
 * Stub generated from .NET type Pchp.Core.Utilities.RuntimeExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class RuntimeExtensions
{
    /**
     * Gets new instance of  which runtime fields are passed from given array. Array is not copied, the  will reference the same instance as given.
     * @param \Pchp\Core\PhpArray $array Array to be used as the class's runtime fields. Can be null.
     * @return \stdClass
     */
    public static function AsStdClass($array) {}

    /**
     * Gets value indicating the array's internal structure is "packed". This means there is no hash table internally, not "holes" in the underlaying array, it only consists of ordered set of items indexed from 0 to Count - 1.
     * @param \Pchp\Core\PhpArray $array Non-null reference to array.
     * @return bool
     */
    public static function IsPacked($array) {}

    /**
     * Ensures the array is not shared among more  instances. Lazily clones if necessary.
     * @param \Pchp\Core\PhpArray $array
     * @return \Pchp\Core\PhpArray
     */
    public static function AsWritable($array) {}

    /**
     * Gets value indicating the array is indexed with sequence of 0..Count.
     * @param \Pchp\Core\PhpArray $array
     * @return bool
     */
    public static function IsList($array) {}

}
