<?php
declare(strict_types=1);

namespace Pchp\Core\Dynamic;

/**
 * Stub generated from .NET type Pchp.Core.Dynamic.CostOf
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Runtime routines that calculates cost of conversion.
 */
abstract class CostOf
{
    /**
     * @method \Pchp\Core\Dynamic\ConversionCost ToInt32(\Pchp\Core\PhpValue $value)
     * @method \Pchp\Core\Dynamic\ConversionCost ToInt64(\Pchp\Core\PhpValue $value)
     * @method \Pchp\Core\Dynamic\ConversionCost ToDouble(\Pchp\Core\PhpValue $value)
     * @method \Pchp\Core\Dynamic\ConversionCost ToIPhpCallable(\Pchp\Core\PhpValue $value)
     */
    /**
     * Gets minimal value of given operands.
     * @param \Pchp\Core\Dynamic\ConversionCost $a
     * @param \Pchp\Core\Dynamic\ConversionCost $b
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function Min($a, $b) {}

    /**
     * Gets maximal value of given operands.
     * @param \Pchp\Core\Dynamic\ConversionCost $a
     * @param \Pchp\Core\Dynamic\ConversionCost $b
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function Max($a, $b) {}

    /**
     * @param \Pchp\Core\Dynamic\ConversionCost $a
     * @param \Pchp\Core\Dynamic\ConversionCost $b
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function Or($a, $b) {}

    /**
     * @param \Pchp\Core\PhpNumber $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToInt32($value) {}

    /**
     * @param \Pchp\Core\PhpNumber $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToInt64($value) {}

    /**
     * @param \Pchp\Core\PhpNumber $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToDouble($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToBoolean($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToSByte($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToByte($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToInt16($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToUInt16($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToUInt32($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToUInt64($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToString($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToChar($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToPhpString($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToSingle($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToDecimal($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToPhpNumber($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToPhpArray($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToDateTime($value) {}

    /**
     * @param \System\Object $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToIPhpCallable($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToIntPtr($value) {}

    /**
     * @param \System\Object $obj
     * @return \Pchp\Core\Dynamic\ConversionCost
     */
    public static function ToNullable($obj) {}

}
