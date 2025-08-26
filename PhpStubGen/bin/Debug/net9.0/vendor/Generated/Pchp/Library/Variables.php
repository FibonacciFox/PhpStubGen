<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Variables
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Variables
{
    /**
     * @method int count(\Pchp\Core\PhpValue $variable, int $mode)
     * @method int intval(\Pchp\Core\PhpValue $variable, int $base)
     */
    /**
     * Counts items in a variable.
     * @param \Pchp\Core\PhpValue $variable The variable which items to count.
     * @param int $mode Whether to count recursively.
     * @return int The number of items in all arrays contained recursively in .
     */
    public static function sizeof($variable, $mode = null) {}

    /**
     * Counts items in a variable.
     * @param \Pchp\Core\PhpValue $variable The variable which items to count.
     * @return int The number of items in all arrays contained recursively in .
     */
    public static function count($variable) {}

    /**
     * Converts to double.
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return float The converted value.
     */
    public static function doubleval($variable) {}

    /**
     * Converts to double.
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return float The converted value.
     */
    public static function floatval($variable) {}

    /**
     * Converts to integer.
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return int The converted value.
     */
    public static function intval($variable) {}

    /**
     * Converts to string.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return string The converted value.
     */
    public static function strval($ctx, $variable) {}

    /**
     * Converts to boolean.
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return bool The converted value.
     */
    public static function boolval($variable) {}

    /**
     * Retrieves name of a variable type.
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return string The string type identifier. See PHP manual for details.
     */
    public static function gettype($variable) {}

    /**
     * @param \Pchp\Core\PhpValue $variable
     * @return string
     */
    public static function get_debug_type($variable) {}

    /**
     * Checks whether a dereferenced variable is integer.
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return bool Whether  is integer.
     */
    public static function is_int($variable) {}

    /**
     * Checks whether a dereferenced variable is integer. Alias for is_int().
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return bool Whether  is integer.
     */
    public static function is_integer($variable) {}

    /**
     * Checks whether a dereferenced variable is long. Alias for .
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return bool Whether  is long.
     */
    public static function is_long($variable) {}

    /**
     * Checks whether a dereferenced variable is boolean.
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return bool Whether  is boolean.
     */
    public static function is_bool($variable) {}

    /**
     * Checks whether a dereferenced variable is double.
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return bool Whether  is double.
     */
    public static function is_float($variable) {}

    /**
     * Checks whether a dereferenced variable is double. Alias for is_float().
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return bool Whether  is double.
     */
    public static function is_double($variable) {}

    /**
     * Checks whether a dereferenced variable is double. Alias for is_float().
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return bool Whether  is double.
     */
    public static function is_real($variable) {}

    /**
     * Checks whether a dereferenced variable is string.
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return bool Whether  is string.
     */
    public static function is_string($variable) {}

    /**
     * Checks whether a dereferenced variable is an .
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return bool Whether  is .
     */
    public static function is_array($variable) {}

    /**
     * Checks whether a dereferenced variable is an instance of class.
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return bool Whether  is .
     */
    public static function is_object($variable) {}

    /**
     * Checks whether a dereferenced variable is a valid .
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return bool Whether  is a valid .
     */
    public static function is_resource($variable) {}

    /**
     * Checks whether a dereferenced variable is a null reference.
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return bool Whether  is a null reference.
     */
    public static function is_null($variable) {}

    /**
     * Verifies that the contents of a variable is an iterable value.
     * @param \Pchp\Core\PhpValue $variable
     * @return bool
     */
    public static function is_iterable($variable) {}

    /**
     * Checks whether a dereferenced variable is a scalar.
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return bool Whether  is an integer, a double, a bool or a string after dereferencing.
     */
    public static function is_scalar($variable) {}

    /**
     * Checks whether a dereferenced variable is numeric.
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @return bool Whether  is integer, double or numeric string.
     */
    public static function is_numeric($variable) {}

    /**
     * Verifies that the contents of a variable can be called as a function.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\IPhpCallable $variable The variable.
     * @param bool $syntaxOnly If true, it is only checked that has a valid structure to be used as a callback. if false, the existence of the function (or method) is also verified.
     * @return bool true if  denotes a function, false otherwise.
     */
    public static function is_callable($ctx, $variable, $syntaxOnly = null) {}

    /**
     * Verify that the contents of a variable is an array or an object implementing  or .
     * @param \Pchp\Core\PhpValue $value
     * @return bool
     */
    public static function is_countable($value) {}

    /**
     * Creates array containing variables and their values.
     * @param \Pchp\Core\PhpArray $locals The table of defined variables.
     * @param array $names Names of the variables - each chan be either or . Names are retrieved recursively from an array.
     * @return \Pchp\Core\PhpArray The  which keys are names of variables and values are deep copies of their values.
     */
    public static function compact($locals, $names) {}

    /**
     * Import variables into the current variables table from an array.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpArray $locals The table of defined variables.
     * @param \Pchp\Core\PhpArray $vars The  containing names of variables and values to be assigned to them.
     * @param \Pchp\Library\ExtractType $type The type of the extraction.
     * @param string $prefix The prefix (can be a null reference) of variables names.
     * @return int The number of variables actually affected by the extraction.
     */
    public static function extract($ctx, $locals, $vars, $type = null, $prefix = null) {}

    /**
     * Outputs or returns human-readable information about a variable.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpValue $value The variable.
     * @param bool $returnString Whether to return a string representation.
     * @return \Pchp\Core\PhpValue A string representation or true if  is false.
     */
    public static function print_r($ctx, $value, $returnString = null) {}

    /**
     * Dumps variables.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param array $variables Variables to be dumped.
     * @return void
     */
    public static function var_dump($ctx, $variables) {}

    /**
     * Dumps a more detailed string representation of value.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param array $variables Variables to be dumped.
     * @return void
     */
    public static function debug_zval_dump($ctx, $variables) {}

    /**
     * Outputs or returns a pars-able string representation of a variable.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpValue $variable The variable.
     * @param bool $returnString Whether to return a string representation.
     * @return string A string representation or a null reference if  is false.
     */
    public static function var_export($ctx, $variable, $returnString = null) {}

}
