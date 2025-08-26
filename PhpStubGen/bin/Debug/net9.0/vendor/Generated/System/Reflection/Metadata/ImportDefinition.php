<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.ImportDefinition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ImportDefinition extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\ImportDefinitionKind
     */
    public $Kind;

    /**
     * @var \System\Reflection\Metadata\BlobHandle
     */
    public $Alias;

    /**
     * @var \System\Reflection\Metadata\AssemblyReferenceHandle
     */
    public $TargetAssembly;

    /**
     * @var \System\Reflection\Metadata\BlobHandle
     */
    public $TargetNamespace;

    /**
     * @var \System\Reflection\Metadata\EntityHandle
     */
    public $TargetType;

}
