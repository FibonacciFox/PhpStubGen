<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.VariablesCore
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class VariablesCore
{
    /**
     * This function returns a multidimensional array containing a list of all defined variables, be them environment, server or user-defined variables, within the scope that get_defined_vars() is called.
     * @param \Pchp\Core\PhpArray $locals The table of defined variables.
     * @return \Pchp\Core\PhpArray
     */
    public static function get_defined_vars($locals) {}

    /**
     * Returns the type of a resource.
     * @param \Pchp\Core\PhpValue $res The resource.
     * @return string The resource type name or null if  is null.
     */
    public static function get_resource_type($res) {}

    /**
     * Get the resource ID for a given resource.
     * @param \Pchp\Core\PhpResource $res
     * @return int
     */
    public static function get_resource_id($res) {}

}
