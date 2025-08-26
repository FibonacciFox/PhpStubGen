<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Functions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Functions
{
    /**
     * Retrieves the number of arguments passed to the current user-function.
     * @param array $args
     * @return int
     */
    public static function func_num_args($args) {}

    /**
     * Retrieves an argument passed to the current user-function.
     * @param array $args
     * @param int $arg_num
     * @return \Pchp\Core\PhpValue
     */
    public static function func_get_arg($args, $arg_num) {}

    /**
     * Returns an array of arguments of the current user-defined function.
     * @param array $args
     * @return \Pchp\Core\PhpArray
     */
    public static function func_get_args($args) {}

    /**
     * Checks the list of defined functions, both built-in and user-defined.
     * @param \Pchp\Core\Context $ctx
     * @param string $function_name
     * @return bool Whether the function is declared.
     */
    public static function function_exists($ctx, $function_name) {}

    /**
     * Retrieves defined functions.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @return \Pchp\Core\PhpArray The  containing two entries with keys "internal" and "user". The former's value is a  containing PHP library functions as values. The latter's value is a  containing user defined functions as values. Keys of both these arrays are integers starting from 0.
     */
    public static function get_defined_functions($ctx) {}

}
