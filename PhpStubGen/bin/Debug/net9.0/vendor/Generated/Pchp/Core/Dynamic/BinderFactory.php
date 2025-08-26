<?php
declare(strict_types=1);

namespace Pchp\Core\Dynamic;

/**
 * Stub generated from .NET type Pchp.Core.Dynamic.BinderFactory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Constructs callsite binders.
 */
abstract class BinderFactory
{
    /**
     * @param string $name
     * @param string $nameOpt
     * @param \System\RuntimeTypeHandle $returnType
     * @return \System\Runtime\CompilerServices\CallSiteBinder
     */
    public static function Function($name, $nameOpt, $returnType) {}

    /**
     * @param string $name
     * @param \System\RuntimeTypeHandle $classContext
     * @param \System\RuntimeTypeHandle $returnType
     * @return \System\Runtime\CompilerServices\CallSiteBinder
     */
    public static function InstanceFunction($name, $classContext, $returnType) {}

    /**
     * @param \System\RuntimeTypeHandle $type
     * @param string $name
     * @param \System\RuntimeTypeHandle $classContext
     * @param \System\RuntimeTypeHandle $returnType
     * @return \System\Runtime\CompilerServices\CallSiteBinder
     */
    public static function StaticFunction($type, $name, $classContext, $returnType) {}

    /**
     * @param string $name
     * @param \System\RuntimeTypeHandle $classContext
     * @param \System\RuntimeTypeHandle $returnType
     * @param \Pchp\CodeAnalysis\Semantics\AccessMask $access
     * @return \System\Runtime\CompilerServices\CallSiteBinder
     */
    public static function GetField($name, $classContext, $returnType, $access) {}

    /**
     * @param string $name
     * @param \System\RuntimeTypeHandle $classContext
     * @param \Pchp\CodeAnalysis\Semantics\AccessMask $access
     * @return \System\Runtime\CompilerServices\CallSiteBinder
     */
    public static function SetField($name, $classContext, $access) {}

    /**
     * @param string $name
     * @param \System\RuntimeTypeHandle $classContext
     * @param \System\RuntimeTypeHandle $returnType
     * @param \Pchp\CodeAnalysis\Semantics\AccessMask $access
     * @return \System\Runtime\CompilerServices\CallSiteBinder
     */
    public static function GetClassConst($name, $classContext, $returnType, $access) {}

}
