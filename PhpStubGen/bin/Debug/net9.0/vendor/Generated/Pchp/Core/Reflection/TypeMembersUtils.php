<?php
declare(strict_types=1);

namespace Pchp\Core\Reflection;

/**
 * Stub generated from .NET type Pchp.Core.Reflection.TypeMembersUtils
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class TypeMembersUtils
{
    /**
     * @method \Pchp\Core\PhpArray GetRuntimeFields(\Pchp\Core\Reflection\PhpTypeInfo $tinfo, \System\Object $instance)
     * @method bool IsVisible(\System\Reflection\MethodBase $m, \System\Type $classCtx)
     * @method \Pchp\Core\Reflection\PhpPropertyInfo GetRuntimeProperty(\Pchp\Core\Reflection\PhpTypeInfo $tinfo, string $propertyName, \System\Object $instance)
     */
    /**
     * Gets runtime instance fields of .
     * @param \stdClass $obj
     * @return \Pchp\Core\PhpArray
     */
    public static function GetRuntimeFields($obj) {}

    /**
     * Gets array of runtime fields in given type. If the array is not instantiated yet, new instance is created and runtime fields initialized. If the type does not support runtime fields, null is returned.
     * @param \Pchp\Core\Reflection\PhpTypeInfo $tinfo
     * @param \System\Object $instance
     * @return \Pchp\Core\PhpArray
     */
    public static function EnsureRuntimeFields($tinfo, $instance) {}

    /**
     * Casts object to given PHP array.
     * @param \System\Object $instance Object instance, cannot be null.
     * @param \Pchp\Core\PhpArray $arr Array to be filled with object instance properties.
     * @return void
     */
    public static function InstanceFieldsToPhpArray($instance, $arr) {}

    /**
     * Gets the number of instance properties contained in this .
     * @param \System\Object $instance
     * @return int
     */
    public static function FieldsCount($instance) {}

    /**
     * @param \System\Reflection\FieldInfo $f
     * @param \System\Type $caller
     * @return bool
     */
    public static function IsVisible($f, $caller) {}

    /**
     * Resolves a method by its name, visible in given .
     * @param \Pchp\Core\Reflection\PhpTypeInfo $tinfo Type info.
     * @param string $name Method name.
     * @param \System\RuntimeTypeHandle $context Current class context.
     * @return \Pchp\Core\Reflection\RoutineInfo Resolved method or null.
     */
    public static function GetVisibleMethod($tinfo, $name, $context = null) {}

    /**
     * Gets descriptor of property defined in given class or its base classes. Does not resolve runtime fields.
     * @param \Pchp\Core\Reflection\PhpTypeInfo $tinfo
     * @param string $name
     * @return \Pchp\Core\Reflection\PhpPropertyInfo Instance of property descriptor or null if such property is not declared.
     */
    public static function GetDeclaredProperty($tinfo, $name) {}

    /**
     * Gets descriptor of property defined in given class or its base classes. Does not resolve runtime fields.
     * @param \Pchp\Core\Reflection\PhpTypeInfo $tinfo
     * @param string $name
     * @return \Pchp\Core\Reflection\PhpPropertyInfo Instance of property descriptor or null if such property is not declared.
     */
    public static function GetDeclaredConstant($tinfo, $name) {}

    /**
     * Gets descriptor representing a runtime field. Can be null if type does not support runtime fields.
     * @param \Pchp\Core\Reflection\PhpTypeInfo $tinfo
     * @param \Pchp\Core\IntStringKey $propertyName
     * @param \System\Object $instance
     * @return \Pchp\Core\Reflection\PhpPropertyInfo
     */
    public static function GetRuntimeProperty($tinfo, $propertyName, $instance) {}

    /**
     * Gets routine static local variables and its value in given .
     * @param \Pchp\Core\Reflection\RoutineInfo $routine The routine.
     * @param \Pchp\Core\Context $ctx Runtime context, variables value will be read with respect to this context.
     * @return array
     */
    public static function GetStaticLocals($routine, $ctx) {}

}
