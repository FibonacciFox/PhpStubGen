<?php
declare(strict_types=1);

namespace System\Reflection\Metadata\Ecma335;

/**
 * Stub generated from .NET type System.Reflection.Metadata.Ecma335.MetadataTokens
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class MetadataTokens
{
    /**
     * @method int GetRowNumber(\System\Reflection\Metadata\MetadataReader $reader, \System\Reflection\Metadata\EntityHandle $handle)
     * @method int GetHeapOffset(\System\Reflection\Metadata\MetadataReader $reader, \System\Reflection\Metadata\Handle $handle)
     * @method int GetHeapOffset(\System\Reflection\Metadata\BlobHandle $handle)
     * @method int GetHeapOffset(\System\Reflection\Metadata\GuidHandle $handle)
     * @method int GetHeapOffset(\System\Reflection\Metadata\UserStringHandle $handle)
     * @method int GetHeapOffset(\System\Reflection\Metadata\StringHandle $handle)
     * @method int GetToken(\System\Reflection\Metadata\MetadataReader $reader, \System\Reflection\Metadata\EntityHandle $handle)
     * @method int GetToken(\System\Reflection\Metadata\MetadataReader $reader, \System\Reflection\Metadata\Handle $handle)
     * @method int GetToken(\System\Reflection\Metadata\EntityHandle $handle)
     * @method \System\Reflection\Metadata\EntityHandle Handle(\System\Reflection\Metadata\Ecma335\TableIndex $tableIndex, int $rowNumber)
     * @method \System\Reflection\Metadata\EntityHandle EntityHandle(\System\Reflection\Metadata\Ecma335\TableIndex $tableIndex, int $rowNumber)
     */
    /**
     * @param \System\Reflection\Metadata\EntityHandle $handle
     * @return int
     */
    public static function GetRowNumber($handle) {}

    /**
     * @param \System\Reflection\Metadata\Handle $handle
     * @return int
     */
    public static function GetHeapOffset($handle) {}

    /**
     * @param \System\Reflection\Metadata\Handle $handle
     * @return int
     */
    public static function GetToken($handle) {}

    /**
     * @param int $token
     * @return \System\Reflection\Metadata\Handle
     */
    public static function Handle($token) {}

    /**
     * @param int $token
     * @return \System\Reflection\Metadata\EntityHandle
     */
    public static function EntityHandle($token) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\MethodDefinitionHandle
     */
    public static function MethodDefinitionHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\MethodImplementationHandle
     */
    public static function MethodImplementationHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\MethodSpecificationHandle
     */
    public static function MethodSpecificationHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\TypeDefinitionHandle
     */
    public static function TypeDefinitionHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\ExportedTypeHandle
     */
    public static function ExportedTypeHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\TypeReferenceHandle
     */
    public static function TypeReferenceHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\TypeSpecificationHandle
     */
    public static function TypeSpecificationHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\InterfaceImplementationHandle
     */
    public static function InterfaceImplementationHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\MemberReferenceHandle
     */
    public static function MemberReferenceHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\FieldDefinitionHandle
     */
    public static function FieldDefinitionHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\EventDefinitionHandle
     */
    public static function EventDefinitionHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\PropertyDefinitionHandle
     */
    public static function PropertyDefinitionHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\StandaloneSignatureHandle
     */
    public static function StandaloneSignatureHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\ParameterHandle
     */
    public static function ParameterHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\GenericParameterHandle
     */
    public static function GenericParameterHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\GenericParameterConstraintHandle
     */
    public static function GenericParameterConstraintHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\ModuleReferenceHandle
     */
    public static function ModuleReferenceHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\AssemblyReferenceHandle
     */
    public static function AssemblyReferenceHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\CustomAttributeHandle
     */
    public static function CustomAttributeHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\DeclarativeSecurityAttributeHandle
     */
    public static function DeclarativeSecurityAttributeHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\ConstantHandle
     */
    public static function ConstantHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\ManifestResourceHandle
     */
    public static function ManifestResourceHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\AssemblyFileHandle
     */
    public static function AssemblyFileHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\DocumentHandle
     */
    public static function DocumentHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\MethodDebugInformationHandle
     */
    public static function MethodDebugInformationHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\LocalScopeHandle
     */
    public static function LocalScopeHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\LocalVariableHandle
     */
    public static function LocalVariableHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\LocalConstantHandle
     */
    public static function LocalConstantHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\ImportScopeHandle
     */
    public static function ImportScopeHandle($rowNumber) {}

    /**
     * @param int $rowNumber
     * @return \System\Reflection\Metadata\CustomDebugInformationHandle
     */
    public static function CustomDebugInformationHandle($rowNumber) {}

    /**
     * @param int $offset
     * @return \System\Reflection\Metadata\UserStringHandle
     */
    public static function UserStringHandle($offset) {}

    /**
     * @param int $offset
     * @return \System\Reflection\Metadata\StringHandle
     */
    public static function StringHandle($offset) {}

    /**
     * @param int $offset
     * @return \System\Reflection\Metadata\BlobHandle
     */
    public static function BlobHandle($offset) {}

    /**
     * @param int $offset
     * @return \System\Reflection\Metadata\GuidHandle
     */
    public static function GuidHandle($offset) {}

    /**
     * @param int $offset
     * @return \System\Reflection\Metadata\DocumentNameBlobHandle
     */
    public static function DocumentNameBlobHandle($offset) {}

}
