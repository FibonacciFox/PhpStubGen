<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.MetadataReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MetadataReader
{
    /**
     * @var int
     */
    public $MetadataLength;

    /**
     * @var \System\Reflection\Metadata\MetadataReaderOptions
     */
    public $Options;

    /**
     * @var string
     */
    public $MetadataVersion;

    /**
     * @var \System\Reflection\Metadata\DebugMetadataHeader
     */
    public $DebugMetadataHeader;

    /**
     * @var \System\Reflection\Metadata\MetadataKind
     */
    public $MetadataKind;

    /**
     * @var \System\Reflection\Metadata\MetadataStringComparer
     */
    public $StringComparer;

    /**
     * @var \System\Reflection\Metadata\MetadataStringDecoder
     */
    public $UTF8Decoder;

    /**
     * @var bool
     */
    public $IsAssembly;

    /**
     * @var \System\Reflection\Metadata\AssemblyReferenceHandleCollection
     */
    public $AssemblyReferences;

    /**
     * @var \System\Reflection\Metadata\TypeDefinitionHandleCollection
     */
    public $TypeDefinitions;

    /**
     * @var \System\Reflection\Metadata\TypeReferenceHandleCollection
     */
    public $TypeReferences;

    /**
     * @var \System\Reflection\Metadata\CustomAttributeHandleCollection
     */
    public $CustomAttributes;

    /**
     * @var \System\Reflection\Metadata\DeclarativeSecurityAttributeHandleCollection
     */
    public $DeclarativeSecurityAttributes;

    /**
     * @var \System\Reflection\Metadata\MemberReferenceHandleCollection
     */
    public $MemberReferences;

    /**
     * @var \System\Reflection\Metadata\ManifestResourceHandleCollection
     */
    public $ManifestResources;

    /**
     * @var \System\Reflection\Metadata\AssemblyFileHandleCollection
     */
    public $AssemblyFiles;

    /**
     * @var \System\Reflection\Metadata\ExportedTypeHandleCollection
     */
    public $ExportedTypes;

    /**
     * @var \System\Reflection\Metadata\MethodDefinitionHandleCollection
     */
    public $MethodDefinitions;

    /**
     * @var \System\Reflection\Metadata\FieldDefinitionHandleCollection
     */
    public $FieldDefinitions;

    /**
     * @var \System\Reflection\Metadata\EventDefinitionHandleCollection
     */
    public $EventDefinitions;

    /**
     * @var \System\Reflection\Metadata\PropertyDefinitionHandleCollection
     */
    public $PropertyDefinitions;

    /**
     * @var \System\Reflection\Metadata\DocumentHandleCollection
     */
    public $Documents;

    /**
     * @var \System\Reflection\Metadata\MethodDebugInformationHandleCollection
     */
    public $MethodDebugInformation;

    /**
     * @var \System\Reflection\Metadata\LocalScopeHandleCollection
     */
    public $LocalScopes;

    /**
     * @var \System\Reflection\Metadata\LocalVariableHandleCollection
     */
    public $LocalVariables;

    /**
     * @var \System\Reflection\Metadata\LocalConstantHandleCollection
     */
    public $LocalConstants;

    /**
     * @var \System\Reflection\Metadata\ImportScopeCollection
     */
    public $ImportScopes;

    /**
     * @var \System\Reflection\Metadata\CustomDebugInformationHandleCollection
     */
    public $CustomDebugInformation;

    /**
     * @method string GetString(\System\Reflection\Metadata\NamespaceDefinitionHandle $handle)
     * @method string GetString(\System\Reflection\Metadata\DocumentNameBlobHandle $handle)
     * @method \System\Reflection\Metadata\BlobReader GetBlobReader(\System\Reflection\Metadata\StringHandle $handle)
     * @method \System\Reflection\Metadata\MethodDebugInformation GetMethodDebugInformation(\System\Reflection\Metadata\MethodDefinitionHandle $handle)
     * @method \System\Reflection\Metadata\CustomDebugInformationHandleCollection GetCustomDebugInformation(\System\Reflection\Metadata\EntityHandle $handle)
     * @method \System\Reflection\Metadata\LocalScopeHandleCollection GetLocalScopes(\System\Reflection\Metadata\MethodDebugInformationHandle $handle)
     */
    /**
     * @param string $assemblyFile
     * @return \System\Reflection\AssemblyName
     */
    public static function GetAssemblyName($assemblyFile) {}

    /**
     * @return \System\Reflection\Metadata\AssemblyDefinition
     */
    public function GetAssemblyDefinition() {}

    /**
     * @param \System\Reflection\Metadata\StringHandle $handle
     * @return string
     */
    public function GetString($handle) {}

    /**
     * @param \System\Reflection\Metadata\BlobHandle $handle
     * @return array
     */
    public function GetBlobBytes($handle) {}

    /**
     * @param \System\Reflection\Metadata\BlobHandle $handle
     * @return \System\Reflection\Metadata\BlobReader
     */
    public function GetBlobReader($handle) {}

    /**
     * @param \System\Reflection\Metadata\UserStringHandle $handle
     * @return string
     */
    public function GetUserString($handle) {}

    /**
     * @param \System\Reflection\Metadata\GuidHandle $handle
     * @return \System\Guid
     */
    public function GetGuid($handle) {}

    /**
     * @return \System\Reflection\Metadata\ModuleDefinition
     */
    public function GetModuleDefinition() {}

    /**
     * @param \System\Reflection\Metadata\AssemblyReferenceHandle $handle
     * @return \System\Reflection\Metadata\AssemblyReference
     */
    public function GetAssemblyReference($handle) {}

    /**
     * @param \System\Reflection\Metadata\TypeDefinitionHandle $handle
     * @return \System\Reflection\Metadata\TypeDefinition
     */
    public function GetTypeDefinition($handle) {}

    /**
     * @return \System\Reflection\Metadata\NamespaceDefinition
     */
    public function GetNamespaceDefinitionRoot() {}

    /**
     * @param \System\Reflection\Metadata\NamespaceDefinitionHandle $handle
     * @return \System\Reflection\Metadata\NamespaceDefinition
     */
    public function GetNamespaceDefinition($handle) {}

    /**
     * @param \System\Reflection\Metadata\TypeReferenceHandle $handle
     * @return \System\Reflection\Metadata\TypeReference
     */
    public function GetTypeReference($handle) {}

    /**
     * @param \System\Reflection\Metadata\ExportedTypeHandle $handle
     * @return \System\Reflection\Metadata\ExportedType
     */
    public function GetExportedType($handle) {}

    /**
     * @param \System\Reflection\Metadata\EntityHandle $handle
     * @return \System\Reflection\Metadata\CustomAttributeHandleCollection
     */
    public function GetCustomAttributes($handle) {}

    /**
     * @param \System\Reflection\Metadata\CustomAttributeHandle $handle
     * @return \System\Reflection\Metadata\CustomAttribute
     */
    public function GetCustomAttribute($handle) {}

    /**
     * @param \System\Reflection\Metadata\DeclarativeSecurityAttributeHandle $handle
     * @return \System\Reflection\Metadata\DeclarativeSecurityAttribute
     */
    public function GetDeclarativeSecurityAttribute($handle) {}

    /**
     * @param \System\Reflection\Metadata\ConstantHandle $handle
     * @return \System\Reflection\Metadata\Constant
     */
    public function GetConstant($handle) {}

    /**
     * @param \System\Reflection\Metadata\MethodDefinitionHandle $handle
     * @return \System\Reflection\Metadata\MethodDefinition
     */
    public function GetMethodDefinition($handle) {}

    /**
     * @param \System\Reflection\Metadata\FieldDefinitionHandle $handle
     * @return \System\Reflection\Metadata\FieldDefinition
     */
    public function GetFieldDefinition($handle) {}

    /**
     * @param \System\Reflection\Metadata\PropertyDefinitionHandle $handle
     * @return \System\Reflection\Metadata\PropertyDefinition
     */
    public function GetPropertyDefinition($handle) {}

    /**
     * @param \System\Reflection\Metadata\EventDefinitionHandle $handle
     * @return \System\Reflection\Metadata\EventDefinition
     */
    public function GetEventDefinition($handle) {}

    /**
     * @param \System\Reflection\Metadata\MethodImplementationHandle $handle
     * @return \System\Reflection\Metadata\MethodImplementation
     */
    public function GetMethodImplementation($handle) {}

    /**
     * @param \System\Reflection\Metadata\MemberReferenceHandle $handle
     * @return \System\Reflection\Metadata\MemberReference
     */
    public function GetMemberReference($handle) {}

    /**
     * @param \System\Reflection\Metadata\MethodSpecificationHandle $handle
     * @return \System\Reflection\Metadata\MethodSpecification
     */
    public function GetMethodSpecification($handle) {}

    /**
     * @param \System\Reflection\Metadata\ParameterHandle $handle
     * @return \System\Reflection\Metadata\Parameter
     */
    public function GetParameter($handle) {}

    /**
     * @param \System\Reflection\Metadata\GenericParameterHandle $handle
     * @return \System\Reflection\Metadata\GenericParameter
     */
    public function GetGenericParameter($handle) {}

    /**
     * @param \System\Reflection\Metadata\GenericParameterConstraintHandle $handle
     * @return \System\Reflection\Metadata\GenericParameterConstraint
     */
    public function GetGenericParameterConstraint($handle) {}

    /**
     * @param \System\Reflection\Metadata\ManifestResourceHandle $handle
     * @return \System\Reflection\Metadata\ManifestResource
     */
    public function GetManifestResource($handle) {}

    /**
     * @param \System\Reflection\Metadata\AssemblyFileHandle $handle
     * @return \System\Reflection\Metadata\AssemblyFile
     */
    public function GetAssemblyFile($handle) {}

    /**
     * @param \System\Reflection\Metadata\StandaloneSignatureHandle $handle
     * @return \System\Reflection\Metadata\StandaloneSignature
     */
    public function GetStandaloneSignature($handle) {}

    /**
     * @param \System\Reflection\Metadata\TypeSpecificationHandle $handle
     * @return \System\Reflection\Metadata\TypeSpecification
     */
    public function GetTypeSpecification($handle) {}

    /**
     * @param \System\Reflection\Metadata\ModuleReferenceHandle $handle
     * @return \System\Reflection\Metadata\ModuleReference
     */
    public function GetModuleReference($handle) {}

    /**
     * @param \System\Reflection\Metadata\InterfaceImplementationHandle $handle
     * @return \System\Reflection\Metadata\InterfaceImplementation
     */
    public function GetInterfaceImplementation($handle) {}

    /**
     * @param \System\Reflection\Metadata\DocumentHandle $handle
     * @return \System\Reflection\Metadata\Document
     */
    public function GetDocument($handle) {}

    /**
     * @param \System\Reflection\Metadata\MethodDebugInformationHandle $handle
     * @return \System\Reflection\Metadata\MethodDebugInformation
     */
    public function GetMethodDebugInformation($handle) {}

    /**
     * @param \System\Reflection\Metadata\LocalScopeHandle $handle
     * @return \System\Reflection\Metadata\LocalScope
     */
    public function GetLocalScope($handle) {}

    /**
     * @param \System\Reflection\Metadata\LocalVariableHandle $handle
     * @return \System\Reflection\Metadata\LocalVariable
     */
    public function GetLocalVariable($handle) {}

    /**
     * @param \System\Reflection\Metadata\LocalConstantHandle $handle
     * @return \System\Reflection\Metadata\LocalConstant
     */
    public function GetLocalConstant($handle) {}

    /**
     * @param \System\Reflection\Metadata\ImportScopeHandle $handle
     * @return \System\Reflection\Metadata\ImportScope
     */
    public function GetImportScope($handle) {}

    /**
     * @param \System\Reflection\Metadata\CustomDebugInformationHandle $handle
     * @return \System\Reflection\Metadata\CustomDebugInformation
     */
    public function GetCustomDebugInformation($handle) {}

    /**
     * @param \System\Reflection\Metadata\MethodDefinitionHandle $handle
     * @return \System\Reflection\Metadata\LocalScopeHandleCollection
     */
    public function GetLocalScopes($handle) {}

}
