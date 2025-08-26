<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpVariable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PhpVariable
{
    /**
     * @method array ToBytesOrNull(\Pchp\Core\PhpValue $value, \Pchp\Core\Context $ctx)
     */
    /**
     * Gets the PHP name of given value, used by gettype().
     * @param \Pchp\Core\PhpValue $value The object which type name to get.
     * @return string The PHP name of the type of .
     */
    public static function GetTypeName($value) {}

    /**
     * Gets the PHP debug type name of given value, used by get_debug_type().
     * @param \Pchp\Core\PhpValue $value
     * @return string
     */
    public static function GetDebugType($value) {}

    /**
     * Gets the PHP class name of given object instance. Returns  in case of argument is null.
     * @param \System\Object $value
     * @return string
     */
    public static function GetClassName($value) {}

    /**
     * Checks whether a string is "valid" PHP variable identifier.
     * @param string $name The variable name.
     * @return bool Whether  is "valid" name of variable, i.e. [_[:alpha:]][_0-9[:alpha:]]*. This doesn't say anything about whether a variable of such name can be used in PHP, e.g. ${0} is ok.
     */
    public static function IsValidName($name) {}

    /**
     * Determines if given callable is syntactically valid.
     * @param \Pchp\Core\IPhpCallable $callable
     * @return bool
     */
    public static function IsValidCallback($callable) {}

    /**
     * Determines if given callable is valid and referes toi an existing function.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\IPhpCallable $callable
     * @return bool
     */
    public static function IsValidBoundCallback($ctx, $callable) {}

    /**
     * Determines whether the value is  or .
     * @param \Pchp\Core\PhpValue $value
     * @return bool
     */
    public static function IsInteger($value) {}

    /**
     * Determines whether the value is  (either as a value or an alias).
     * @param \Pchp\Core\PhpValue $value
     * @return bool
     */
    public static function IsBoolean($value) {}

    /**
     * Determines whether the value is .
     * @param \Pchp\Core\PhpValue $value
     * @return bool
     */
    public static function IsDouble($value) {}

    /**
     * In case value is a resource, gets its reference.
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\PhpResource
     */
    public static function AsResource($value) {}

    /**
     * In case value contains , its instance is returned. Otherwise null.
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\PhpArray
     */
    public static function ArrayOrNull($value) {}

    /**
     * Alias to .
     * @param \Pchp\Core\PhpValue $value
     * @return string
     */
    public static function AsString($value) {}

    /**
     * In case given value contains a string ( or ), its string representation is returned. Otherwise null.
     * @param \Pchp\Core\PhpValue $value
     * @return string
     */
    public static function ToStringOrNull($value) {}

    /**
     * In case given value contains a string ( or ), its string representation is returned. Otherwise null.
     * @param \Pchp\Core\PhpValue $value
     * @return array
     */
    public static function ToBytesOrNull($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @param \Pchp\Core\Context $ctx
     * @return array
     */
    public static function ToBytes($value, $ctx) {}

    /**
     * In case the value contains a php string with binary data, gets array of bytes. Otherwise null.
     * @param \Pchp\Core\PhpValue $value
     * @param \Pchp\Core\Context $ctx
     * @return array
     */
    public static function AsBytesOrNull($value, $ctx) {}

    /**
     * In case given value contains an array (), it is returned. Otherwise null.
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\PhpArray
     */
    public static function AsArray($value) {}

    /**
     * Checks the value is of type string (both unicode and single-byte) or an alias to a string.
     * @param \Pchp\Core\PhpValue $value
     * @return bool
     */
    public static function IsString($value) {}

}
