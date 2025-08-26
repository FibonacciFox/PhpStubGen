<?php
declare(strict_types=1);

namespace Avalonia\Utilities;

/**
 * Stub generated from .NET type Avalonia.Utilities.TypeUtilities
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides utilities for working with types at runtime.
 */
abstract class TypeUtilities
{
    /**
     * Returns a value indicating whether null can be assigned to the specified type.
     * @param \System\Type $type The type.
     * @return bool True if the type accepts null values; otherwise false.
     */
    public static function AcceptsNull($type) {}

    /**
     * Convert a value to a type by any means possible, returning the default for that type if the value could not be converted.
     * @param \System\Object $value The value to convert.
     * @param \System\Type $type The type to convert to.
     * @param \System\Globalization\CultureInfo $culture The culture to use.
     * @return \System\Object A value of .
     */
    public static function ConvertOrDefault($value, $type, $culture) {}

    /**
     * Convert a value to a type using the implicit conversions allowed by the C# language or return the default for the type if the value could not be converted.
     * @param \System\Object $value The value to convert.
     * @param \System\Type $type The type to convert to.
     * @return \System\Object A value of .
     */
    public static function ConvertImplicitOrDefault($value, $type) {}

    /**
     * Gets the default value for the specified type.
     * @param \System\Type $type The type.
     * @return \System\Object The default value.
     */
    public static function Default($type) {}

    /**
     * Determines if a type is numeric.  Nullable numeric types are considered numeric.
     * @param \System\Type $type
     * @return bool True if the type is numeric; otherwise false.
     */
    public static function IsNumeric($type) {}

}
