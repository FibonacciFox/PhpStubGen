<?php
declare(strict_types=1);

namespace System\Xaml\Permissions;

/**
 * Stub generated from .NET type System.Xaml.Permissions.XamlAccessLevel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines access control to assemblies and types for purposes of XAML loading.
 */
class XamlAccessLevel
{
    /**
     * @var \System\Reflection\AssemblyName
     * Gets the  of the assembly for which this  determines permissions.
     */
    public $AssemblyAccessToAssemblyName;

    /**
     * @var string
     * Gets the unqualified string name of the type for which this  determines permissions.
     */
    public $PrivateAccessToTypeName;

    /**
     * @method \System\Xaml\Permissions\XamlAccessLevel AssemblyAccessTo(\System\Reflection\AssemblyName $assemblyName)
     * @method \System\Xaml\Permissions\XamlAccessLevel PrivateAccessTo(\System\Type $type)
     */
    /**
     * Returns a  instance based on an assembly requested by .
     * @param \System\Reflection\Assembly $assembly The assembly for the request.
     * @return \System\Xaml\Permissions\XamlAccessLevel A  instance, with the  value used as source information for .
     */
    public static function AssemblyAccessTo($assembly) {}

    /**
     * Returns a  instance based on a specific type specified by its qualified name.
     * @param string $assemblyQualifiedTypeName A string that is parsed as an assembly-qualified type name.
     * @return \System\Xaml\Permissions\XamlAccessLevel A  instance, with the  value used as source information for  and  determined by reflection on the type.
     */
    public static function PrivateAccessTo($assemblyQualifiedTypeName) {}

}
