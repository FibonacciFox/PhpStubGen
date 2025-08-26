<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.TypeName
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class TypeName
{
    /**
     * @var string
     */
    public $AssemblyQualifiedName;

    /**
     * @var \System\Reflection\Metadata\AssemblyNameInfo
     */
    public $AssemblyName;

    /**
     * @var \System\Reflection\Metadata\TypeName
     */
    public $DeclaringType;

    /**
     * @var string
     */
    public $FullName;

    /**
     * @var bool
     */
    public $IsArray;

    /**
     * @var bool
     */
    public $IsConstructedGenericType;

    /**
     * @var bool
     */
    public $IsSimple;

    /**
     * @var bool
     */
    public $IsByRef;

    /**
     * @var bool
     */
    public $IsNested;

    /**
     * @var bool
     */
    public $IsSZArray;

    /**
     * @var bool
     */
    public $IsPointer;

    /**
     * @var bool
     */
    public $IsVariableBoundArrayType;

    /**
     * @var string
     */
    public $Name;

    /**
     * @return int
     */
    public function GetNodeCount() {}

    /**
     * @return \System\Reflection\Metadata\TypeName
     */
    public function GetElementType() {}

    /**
     * @return \System\Reflection\Metadata\TypeName
     */
    public function GetGenericTypeDefinition() {}

    /**
     * @return int
     */
    public function GetArrayRank() {}

    /**
     * @param \System\Reflection\Metadata\AssemblyNameInfo $assemblyName
     * @return \System\Reflection\Metadata\TypeName
     */
    public function WithAssemblyName($assemblyName) {}

    /**
     * @return \System\Reflection\Metadata\TypeName
     */
    public function MakeSZArrayTypeName() {}

    /**
     * @param int $rank
     * @return \System\Reflection\Metadata\TypeName
     */
    public function MakeArrayTypeName($rank) {}

    /**
     * @return \System\Reflection\Metadata\TypeName
     */
    public function MakePointerTypeName() {}

    /**
     * @return \System\Reflection\Metadata\TypeName
     */
    public function MakeByRefTypeName() {}

}
