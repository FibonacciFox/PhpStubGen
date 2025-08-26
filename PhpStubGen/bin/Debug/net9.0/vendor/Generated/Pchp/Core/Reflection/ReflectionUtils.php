<?php
declare(strict_types=1);

namespace Pchp\Core\Reflection;

/**
 * Stub generated from .NET type Pchp.Core.Reflection.ReflectionUtils
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ReflectionUtils
{
    /**
     * @var string
     * Well known assembly token key of Peachpie assemblies.
     */
    public static $PeachpieAssemblyTokenKey;

    /**
     * Gets assembly public key token as string.
     * @param \System\Reflection\Assembly $assembly
     * @return string
     */
    public static function GetPublicKeyTokenString($assembly) {}

    /**
     * Determines whether given name is valid PHP field, function or class name.
     * @param string $name
     * @return bool
     */
    public static function IsAllowedPhpName($name) {}

    /**
     * Gets value indicating the member has been marked as hidden in PHP context.
     * @param \System\Reflection\MemberInfo $m
     * @return bool
     */
    public static function IsPhpHidden($m) {}

    /**
     * Checks the fields represents special PHP runtime fields.
     * @param \System\Reflection\FieldInfo $fld
     * @return bool
     */
    public static function IsRuntimeFields($fld) {}

    /**
     * Checks if the field represents special PHP context holder.
     * @param \System\Reflection\FieldInfo $fld
     * @return bool
     */
    public static function IsContextField($fld) {}

    /**
     * Determines whether given constructor is PhpFieldsOnlyCtorAttribute.
     * @param \System\Reflection\ConstructorInfo $ctor
     * @return bool
     */
    public static function IsPhpFieldsOnlyCtor($ctor) {}

    /**
     * Gets value indicating the given type is a type of a class instance excluding builtin PHP value types.
     * @param \System\Type $t
     * @return bool
     */
    public static function IsPhpClassType($t) {}

    /**
     * Determines if the given type represents a compiled PHP's trait.
     * @param \System\Type $t Type, cannot be null.
     * @return bool
     */
    public static function IsTraitType($t) {}

    /**
     * Determines the type is not interface nor abstract.
     * @param \System\Type $t
     * @return bool
     */
    public static function IsInstantiable($t) {}

    /**
     * Determines whether the method is declared in user's PHP code (within a user type or within a source script).
     * @param \System\Reflection\MethodBase $method
     * @return bool
     */
    public static function IsUserRoutine($method) {}

    /**
     * @param \System\Type $type
     * @return bool
     */
    public static function IsInExtensionLibrary($type) {}

    /**
     * @param \System\Reflection\Assembly $assembly
     * @return bool
     */
    public static function IsPhpExtensionAssembly($assembly) {}

    /**
     * Determines if given type is not visible to PHP runtime. We implement these types implicitly in compile time, so we should ignore them at proper places.
     * @param \System\Type $t
     * @return bool
     */
    public static function IsHiddenType($t) {}

    /**
     * Determines the parameter is considered as implicitly passed by runtime.
     * @param \System\Reflection\ParameterInfo $p
     * @return bool
     */
    public static function IsImplicitParameter($p) {}

    /**
     * Gets count of implicit parameters. Such parameters are passed by runtime automatically and not read from given arguments.
     * @param array $ps
     * @return int
     */
    public static function ImplicitParametersCount($ps) {}

    /**
     * Gets  of given script type (the type that represents a compiled script file).
     * @param \System\Type $scriptType
     * @return \Pchp\Core\ScriptAttribute The attribute or null.
     */
    public static function GetScriptAttribute($scriptType) {}

    /**
     * Gets types of parameters of given method
     * @param \System\Reflection\MethodBase $method
     * @return array
     */
    public static function GetParametersType($method) {}

    /**
     * Determines if the routine is entirely public.
     * @param \Pchp\Core\Reflection\RoutineInfo $routine
     * @return bool
     */
    public static function IsPublic($routine) {}

    /**
     * @param \System\Reflection\MemberInfo $m
     * @return bool
     */
    public static function IsPhpPublic($m) {}

    /**
     * @param \System\Reflection\MemberInfo $m
     * @return bool
     */
    public static function IsPhpProtected($m) {}

    /**
     * @param \System\Reflection\MemberInfo $m
     * @return bool
     */
    public static function IsPhpPrivate($m) {}

    /**
     * Determines whether given parameter allows NULL as the argument value.
     * @param \System\Reflection\ParameterInfo $p
     * @return bool
     */
    public static function IsNullable($p) {}

}
