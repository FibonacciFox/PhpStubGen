<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.StrictConvert
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Strict type conversion operations. Throws an exception if type does not match and numeric conversion does not exist.
 */
abstract class StrictConvert
{
    /**
     * @method int ToLong(\Pchp\Core\PhpString $value)
     * @method int ToLong(\Pchp\Core\PhpAlias $alias)
     * @method int ToLong(\Pchp\Core\PhpValue $value)
     * @method float ToDouble(\Pchp\Core\PhpValue $value)
     * @method string ToString(\Pchp\Core\PhpValue $value, \Pchp\Core\Context $ctx)
     * @method string ToString(array $value, \Pchp\Core\Context $ctx)
     * @method string ToString(\Pchp\Core\PhpArray $_)
     */
    /**
     * @param string $value
     * @return int
     */
    public static function ToLong($value) {}

    /**
     * @param string $value
     * @return float
     */
    public static function ToDouble($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\PhpArray
     */
    public static function ToArray($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \System\Object
     */
    public static function AsObject($value) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \System\Object
     */
    public static function AsResource($value) {}

    /**
     * @param \System\Object $obj
     * @return string
     */
    public static function ToString($obj) {}

    /**
     * Gets the underlying PHP string if present, a new PHP string representing the value otherwise.
     * @param \Pchp\Core\PhpValue $value
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpString
     */
    public static function ToPhpString($value, $ctx) {}

}
