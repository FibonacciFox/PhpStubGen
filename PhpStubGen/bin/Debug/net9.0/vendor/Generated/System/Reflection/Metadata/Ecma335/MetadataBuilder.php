<?php
declare(strict_types=1);

namespace System\Reflection\Metadata\Ecma335;

/**
 * Stub generated from .NET type System.Reflection.Metadata.Ecma335.MetadataBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MetadataBuilder
{
    /**
     * @method void SetCapacity(\System\Reflection\Metadata\Ecma335\HeapIndex $heap, int $byteCount)
     * @method \System\Reflection\Metadata\BlobHandle GetOrAddBlob(array $value)
     */
    /**
     * @param \System\Reflection\Metadata\Ecma335\TableIndex $table
     * @param int $rowCount
     * @return void
     */
    public function SetCapacity($table, $rowCount) {}

    /**
     * @param \System\Reflection\Metadata\Ecma335\TableIndex $table
     * @return int
     */
    public function GetRowCount($table) {}

    /**
     * @param int $generation
     * @param \System\Reflection\Metadata\StringHandle $moduleName
     * @param \System\Reflection\Metadata\GuidHandle $mvid
     * @param \System\Reflection\Metadata\GuidHandle $encId
     * @param \System\Reflection\Metadata\GuidHandle $encBaseId
     * @return \System\Reflection\Metadata\ModuleDefinitionHandle
     */
    public function AddModule($generation, $moduleName, $mvid, $encId, $encBaseId) {}

    /**
     * @param \System\Reflection\Metadata\StringHandle $name
     * @param \System\Version $version
     * @param \System\Reflection\Metadata\StringHandle $culture
     * @param \System\Reflection\Metadata\BlobHandle $publicKey
     * @param \System\Reflection\AssemblyFlags $flags
     * @param \System\Reflection\AssemblyHashAlgorithm $hashAlgorithm
     * @return \System\Reflection\Metadata\AssemblyDefinitionHandle
     */
    public function AddAssembly($name, $version, $culture, $publicKey, $flags, $hashAlgorithm) {}

    /**
     * @param \System\Reflection\Metadata\StringHandle $name
     * @param \System\Version $version
     * @param \System\Reflection\Metadata\StringHandle $culture
     * @param \System\Reflection\Metadata\BlobHandle $publicKeyOrToken
     * @param \System\Reflection\AssemblyFlags $flags
     * @param \System\Reflection\Metadata\BlobHandle $hashValue
     * @return \System\Reflection\Metadata\AssemblyReferenceHandle
     */
    public function AddAssemblyReference($name, $version, $culture, $publicKeyOrToken, $flags, $hashValue) {}

    /**
     * @param \System\Reflection\TypeAttributes $attributes
     * @param \System\Reflection\Metadata\StringHandle $namespace
     * @param \System\Reflection\Metadata\StringHandle $name
     * @param \System\Reflection\Metadata\EntityHandle $baseType
     * @param \System\Reflection\Metadata\FieldDefinitionHandle $fieldList
     * @param \System\Reflection\Metadata\MethodDefinitionHandle $methodList
     * @return \System\Reflection\Metadata\TypeDefinitionHandle
     */
    public function AddTypeDefinition($attributes, $namespace, $name, $baseType, $fieldList, $methodList) {}

    /**
     * @param \System\Reflection\Metadata\TypeDefinitionHandle $type
     * @param int $packingSize
     * @param int $size
     * @return void
     */
    public function AddTypeLayout($type, $packingSize, $size) {}

    /**
     * @param \System\Reflection\Metadata\TypeDefinitionHandle $type
     * @param \System\Reflection\Metadata\EntityHandle $implementedInterface
     * @return \System\Reflection\Metadata\InterfaceImplementationHandle
     */
    public function AddInterfaceImplementation($type, $implementedInterface) {}

    /**
     * @param \System\Reflection\Metadata\TypeDefinitionHandle $type
     * @param \System\Reflection\Metadata\TypeDefinitionHandle $enclosingType
     * @return void
     */
    public function AddNestedType($type, $enclosingType) {}

    /**
     * @param \System\Reflection\Metadata\EntityHandle $resolutionScope
     * @param \System\Reflection\Metadata\StringHandle $namespace
     * @param \System\Reflection\Metadata\StringHandle $name
     * @return \System\Reflection\Metadata\TypeReferenceHandle
     */
    public function AddTypeReference($resolutionScope, $namespace, $name) {}

    /**
     * @param \System\Reflection\Metadata\BlobHandle $signature
     * @return \System\Reflection\Metadata\TypeSpecificationHandle
     */
    public function AddTypeSpecification($signature) {}

    /**
     * @param \System\Reflection\Metadata\BlobHandle $signature
     * @return \System\Reflection\Metadata\StandaloneSignatureHandle
     */
    public function AddStandaloneSignature($signature) {}

    /**
     * @param \System\Reflection\PropertyAttributes $attributes
     * @param \System\Reflection\Metadata\StringHandle $name
     * @param \System\Reflection\Metadata\BlobHandle $signature
     * @return \System\Reflection\Metadata\PropertyDefinitionHandle
     */
    public function AddProperty($attributes, $name, $signature) {}

    /**
     * @param \System\Reflection\Metadata\TypeDefinitionHandle $declaringType
     * @param \System\Reflection\Metadata\PropertyDefinitionHandle $propertyList
     * @return void
     */
    public function AddPropertyMap($declaringType, $propertyList) {}

    /**
     * @param \System\Reflection\EventAttributes $attributes
     * @param \System\Reflection\Metadata\StringHandle $name
     * @param \System\Reflection\Metadata\EntityHandle $type
     * @return \System\Reflection\Metadata\EventDefinitionHandle
     */
    public function AddEvent($attributes, $name, $type) {}

    /**
     * @param \System\Reflection\Metadata\TypeDefinitionHandle $declaringType
     * @param \System\Reflection\Metadata\EventDefinitionHandle $eventList
     * @return void
     */
    public function AddEventMap($declaringType, $eventList) {}

    /**
     * @param \System\Reflection\Metadata\EntityHandle $parent
     * @param \System\Object $value
     * @return \System\Reflection\Metadata\ConstantHandle
     */
    public function AddConstant($parent, $value) {}

    /**
     * @param \System\Reflection\Metadata\EntityHandle $association
     * @param \System\Reflection\MethodSemanticsAttributes $semantics
     * @param \System\Reflection\Metadata\MethodDefinitionHandle $methodDefinition
     * @return void
     */
    public function AddMethodSemantics($association, $semantics, $methodDefinition) {}

    /**
     * @param \System\Reflection\Metadata\EntityHandle $parent
     * @param \System\Reflection\Metadata\EntityHandle $constructor
     * @param \System\Reflection\Metadata\BlobHandle $value
     * @return \System\Reflection\Metadata\CustomAttributeHandle
     */
    public function AddCustomAttribute($parent, $constructor, $value) {}

    /**
     * @param \System\Reflection\Metadata\EntityHandle $method
     * @param \System\Reflection\Metadata\BlobHandle $instantiation
     * @return \System\Reflection\Metadata\MethodSpecificationHandle
     */
    public function AddMethodSpecification($method, $instantiation) {}

    /**
     * @param \System\Reflection\Metadata\StringHandle $moduleName
     * @return \System\Reflection\Metadata\ModuleReferenceHandle
     */
    public function AddModuleReference($moduleName) {}

    /**
     * @param \System\Reflection\ParameterAttributes $attributes
     * @param \System\Reflection\Metadata\StringHandle $name
     * @param int $sequenceNumber
     * @return \System\Reflection\Metadata\ParameterHandle
     */
    public function AddParameter($attributes, $name, $sequenceNumber) {}

    /**
     * @param \System\Reflection\Metadata\EntityHandle $parent
     * @param \System\Reflection\GenericParameterAttributes $attributes
     * @param \System\Reflection\Metadata\StringHandle $name
     * @param int $index
     * @return \System\Reflection\Metadata\GenericParameterHandle
     */
    public function AddGenericParameter($parent, $attributes, $name, $index) {}

    /**
     * @param \System\Reflection\Metadata\GenericParameterHandle $genericParameter
     * @param \System\Reflection\Metadata\EntityHandle $constraint
     * @return \System\Reflection\Metadata\GenericParameterConstraintHandle
     */
    public function AddGenericParameterConstraint($genericParameter, $constraint) {}

    /**
     * @param \System\Reflection\FieldAttributes $attributes
     * @param \System\Reflection\Metadata\StringHandle $name
     * @param \System\Reflection\Metadata\BlobHandle $signature
     * @return \System\Reflection\Metadata\FieldDefinitionHandle
     */
    public function AddFieldDefinition($attributes, $name, $signature) {}

    /**
     * @param \System\Reflection\Metadata\FieldDefinitionHandle $field
     * @param int $offset
     * @return void
     */
    public function AddFieldLayout($field, $offset) {}

    /**
     * @param \System\Reflection\Metadata\EntityHandle $parent
     * @param \System\Reflection\Metadata\BlobHandle $descriptor
     * @return void
     */
    public function AddMarshallingDescriptor($parent, $descriptor) {}

    /**
     * @param \System\Reflection\Metadata\FieldDefinitionHandle $field
     * @param int $offset
     * @return void
     */
    public function AddFieldRelativeVirtualAddress($field, $offset) {}

    /**
     * @param \System\Reflection\MethodAttributes $attributes
     * @param \System\Reflection\MethodImplAttributes $implAttributes
     * @param \System\Reflection\Metadata\StringHandle $name
     * @param \System\Reflection\Metadata\BlobHandle $signature
     * @param int $bodyOffset
     * @param \System\Reflection\Metadata\ParameterHandle $parameterList
     * @return \System\Reflection\Metadata\MethodDefinitionHandle
     */
    public function AddMethodDefinition($attributes, $implAttributes, $name, $signature, $bodyOffset, $parameterList) {}

    /**
     * @param \System\Reflection\Metadata\MethodDefinitionHandle $method
     * @param \System\Reflection\MethodImportAttributes $attributes
     * @param \System\Reflection\Metadata\StringHandle $name
     * @param \System\Reflection\Metadata\ModuleReferenceHandle $module
     * @return void
     */
    public function AddMethodImport($method, $attributes, $name, $module) {}

    /**
     * @param \System\Reflection\Metadata\TypeDefinitionHandle $type
     * @param \System\Reflection\Metadata\EntityHandle $methodBody
     * @param \System\Reflection\Metadata\EntityHandle $methodDeclaration
     * @return \System\Reflection\Metadata\MethodImplementationHandle
     */
    public function AddMethodImplementation($type, $methodBody, $methodDeclaration) {}

    /**
     * @param \System\Reflection\Metadata\EntityHandle $parent
     * @param \System\Reflection\Metadata\StringHandle $name
     * @param \System\Reflection\Metadata\BlobHandle $signature
     * @return \System\Reflection\Metadata\MemberReferenceHandle
     */
    public function AddMemberReference($parent, $name, $signature) {}

    /**
     * @param \System\Reflection\ManifestResourceAttributes $attributes
     * @param \System\Reflection\Metadata\StringHandle $name
     * @param \System\Reflection\Metadata\EntityHandle $implementation
     * @param int $offset
     * @return \System\Reflection\Metadata\ManifestResourceHandle
     */
    public function AddManifestResource($attributes, $name, $implementation, $offset) {}

    /**
     * @param \System\Reflection\Metadata\StringHandle $name
     * @param \System\Reflection\Metadata\BlobHandle $hashValue
     * @param bool $containsMetadata
     * @return \System\Reflection\Metadata\AssemblyFileHandle
     */
    public function AddAssemblyFile($name, $hashValue, $containsMetadata) {}

    /**
     * @param \System\Reflection\TypeAttributes $attributes
     * @param \System\Reflection\Metadata\StringHandle $namespace
     * @param \System\Reflection\Metadata\StringHandle $name
     * @param \System\Reflection\Metadata\EntityHandle $implementation
     * @param int $typeDefinitionId
     * @return \System\Reflection\Metadata\ExportedTypeHandle
     */
    public function AddExportedType($attributes, $namespace, $name, $implementation, $typeDefinitionId) {}

    /**
     * @param \System\Reflection\Metadata\EntityHandle $parent
     * @param \System\Reflection\DeclarativeSecurityAction $action
     * @param \System\Reflection\Metadata\BlobHandle $permissionSet
     * @return \System\Reflection\Metadata\DeclarativeSecurityAttributeHandle
     */
    public function AddDeclarativeSecurityAttribute($parent, $action, $permissionSet) {}

    /**
     * @param \System\Reflection\Metadata\EntityHandle $entity
     * @param \System\Reflection\Metadata\Ecma335\EditAndContinueOperation $code
     * @return void
     */
    public function AddEncLogEntry($entity, $code) {}

    /**
     * @param \System\Reflection\Metadata\EntityHandle $entity
     * @return void
     */
    public function AddEncMapEntry($entity) {}

    /**
     * @param \System\Reflection\Metadata\BlobHandle $name
     * @param \System\Reflection\Metadata\GuidHandle $hashAlgorithm
     * @param \System\Reflection\Metadata\BlobHandle $hash
     * @param \System\Reflection\Metadata\GuidHandle $language
     * @return \System\Reflection\Metadata\DocumentHandle
     */
    public function AddDocument($name, $hashAlgorithm, $hash, $language) {}

    /**
     * @param \System\Reflection\Metadata\DocumentHandle $document
     * @param \System\Reflection\Metadata\BlobHandle $sequencePoints
     * @return \System\Reflection\Metadata\MethodDebugInformationHandle
     */
    public function AddMethodDebugInformation($document, $sequencePoints) {}

    /**
     * @param \System\Reflection\Metadata\MethodDefinitionHandle $method
     * @param \System\Reflection\Metadata\ImportScopeHandle $importScope
     * @param \System\Reflection\Metadata\LocalVariableHandle $variableList
     * @param \System\Reflection\Metadata\LocalConstantHandle $constantList
     * @param int $startOffset
     * @param int $length
     * @return \System\Reflection\Metadata\LocalScopeHandle
     */
    public function AddLocalScope($method, $importScope, $variableList, $constantList, $startOffset, $length) {}

    /**
     * @param \System\Reflection\Metadata\LocalVariableAttributes $attributes
     * @param int $index
     * @param \System\Reflection\Metadata\StringHandle $name
     * @return \System\Reflection\Metadata\LocalVariableHandle
     */
    public function AddLocalVariable($attributes, $index, $name) {}

    /**
     * @param \System\Reflection\Metadata\StringHandle $name
     * @param \System\Reflection\Metadata\BlobHandle $signature
     * @return \System\Reflection\Metadata\LocalConstantHandle
     */
    public function AddLocalConstant($name, $signature) {}

    /**
     * @param \System\Reflection\Metadata\ImportScopeHandle $parentScope
     * @param \System\Reflection\Metadata\BlobHandle $imports
     * @return \System\Reflection\Metadata\ImportScopeHandle
     */
    public function AddImportScope($parentScope, $imports) {}

    /**
     * @param \System\Reflection\Metadata\MethodDefinitionHandle $moveNextMethod
     * @param \System\Reflection\Metadata\MethodDefinitionHandle $kickoffMethod
     * @return void
     */
    public function AddStateMachineMethod($moveNextMethod, $kickoffMethod) {}

    /**
     * @param \System\Reflection\Metadata\EntityHandle $parent
     * @param \System\Reflection\Metadata\GuidHandle $kind
     * @param \System\Reflection\Metadata\BlobHandle $value
     * @return \System\Reflection\Metadata\CustomDebugInformationHandle
     */
    public function AddCustomDebugInformation($parent, $kind, $value) {}

    /**
     * @param \System\Reflection\Metadata\BlobBuilder $value
     * @return \System\Reflection\Metadata\BlobHandle
     */
    public function GetOrAddBlob($value) {}

    /**
     * @param \System\Object $value
     * @return \System\Reflection\Metadata\BlobHandle
     */
    public function GetOrAddConstantBlob($value) {}

    /**
     * @param string $value
     * @return \System\Reflection\Metadata\BlobHandle
     */
    public function GetOrAddBlobUTF16($value) {}

    /**
     * @param string $value
     * @param bool $allowUnpairedSurrogates
     * @return \System\Reflection\Metadata\BlobHandle
     */
    public function GetOrAddBlobUTF8($value, $allowUnpairedSurrogates = null) {}

    /**
     * @param string $value
     * @return \System\Reflection\Metadata\BlobHandle
     */
    public function GetOrAddDocumentName($value) {}

    /**
     * @param \System\Guid $guid
     * @return \System\Reflection\Metadata\GuidHandle
     */
    public function GetOrAddGuid($guid) {}

    /**
     * @param string $value
     * @return \System\Reflection\Metadata\StringHandle
     */
    public function GetOrAddString($value) {}

    /**
     * @param string $value
     * @return \System\Reflection\Metadata\UserStringHandle
     */
    public function GetOrAddUserString($value) {}

}
