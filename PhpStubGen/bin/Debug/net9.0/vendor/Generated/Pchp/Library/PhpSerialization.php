<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.PhpSerialization
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PhpSerialization
{
    /**
     * Generates a storable representation of a value.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \System\RuntimeTypeHandle $caller Caller class context.
     * @param \Pchp\Core\PhpValue $value The value to be serialized.
     * @return \Pchp\Core\PhpString
     */
    public static function serialize($ctx, $caller, $value) {}

    /**
     * Creates a PHP value from a stored representation.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \System\RuntimeTypeHandle $caller Class context.
     * @param \Pchp\Core\PhpString $str The serialized string.
     * @param \Pchp\Core\PhpArray $options Any options to be provided to unserialize(), as an associative array.
     * @return \Pchp\Core\PhpValue The converted value is returned, and can be a boolean, integer, float, string, array or object. In case the passed string is not unserializeable, FALSE is returned and E_NOTICE is issued.
     */
    public static function unserialize($ctx, $caller, $str, $options = null) {}

}
