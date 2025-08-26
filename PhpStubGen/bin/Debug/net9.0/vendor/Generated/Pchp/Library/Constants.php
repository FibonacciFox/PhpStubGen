<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Constants
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implements PHP function over constants.
 */
abstract class Constants
{
    /**
     * @method bool define(\Pchp\Core\Context $ctx, string $constant_name, \Pchp\Core\PhpValue $value, bool $case_insensitive)
     */
    /**
     * Defines a constant.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $constant_name The name of the constant. Can be arbitrary string.
     * @param \Pchp\Core\PhpValue $value The value of the constant. Can be null or a scalar or array.
     * @return bool Whether the new constant has been defined.
     */
    public static function define($ctx, $constant_name, $value) {}

    /**
     * Determines whether a constant is defined.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \System\RuntimeTypeHandle $callerCtx type of caller class. Used to resolve reserved type names if used in .
     * @param \System\Object $this Optional. Reference to $this object. Used to resolve static:: type reference.
     * @param string $constant_name The name of the constant. Might be a class constant.
     * @return bool Whether the constant is defined.
     */
    public static function defined($ctx, $callerCtx, $this, $constant_name) {}

    /**
     * Retrieves defined constants.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param bool $categorize Returns a multi-dimensional array with categories in the keys of the first dimension and constants and their values in the second dimension.
     * @return \Pchp\Core\PhpArray Retrives the names and values of all the constants currently defined.
     */
    public static function get_defined_constants($ctx, $categorize = null) {}

}
