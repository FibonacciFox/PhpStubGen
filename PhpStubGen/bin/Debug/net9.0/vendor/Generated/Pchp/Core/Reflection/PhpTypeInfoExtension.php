<?php
declare(strict_types=1);

namespace Pchp\Core\Reflection;

/**
 * Stub generated from .NET type Pchp.Core.Reflection.PhpTypeInfoExtension
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PhpTypeInfoExtension
{
    /**
     * @method \Pchp\Core\Reflection\PhpTypeInfo GetPhpTypeInfo(\System\RuntimeTypeHandle $handle)
     * @method \Pchp\Core\Reflection\PhpTypeInfo GetPhpTypeInfo(\System\Reflection\TypeInfo $typeInfo)
     * @method \Pchp\Core\Reflection\PhpTypeInfo GetPhpTypeInfo(\System\Object $obj)
     */
    /**
     * Gets  of given .
     * @param \System\Type $type
     * @return \Pchp\Core\Reflection\PhpTypeInfo
     */
    public static function GetPhpTypeInfo($type) {}

    /**
     * Gets value indicating the type has been declared in the context.
     * @param \Pchp\Core\Reflection\PhpTypeInfo $phptype
     * @param \Pchp\Core\Context $ctx
     * @return bool
     */
    public static function IsDeclared($phptype, $ctx) {}

    /**
     * Creates instance of the class without invoking its constructor.
     * @param \Pchp\Core\Reflection\PhpTypeInfo $phptype
     * @param \Pchp\Core\Context $ctx
     * @return \System\Object
     */
    public static function CreateUninitializedInstance($phptype, $ctx) {}

}
