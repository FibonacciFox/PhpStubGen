<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.AssemblyFile
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class AssemblyFile extends \System\ValueType
{
    /**
     * @var bool
     */
    public $ContainsMetadata;

    /**
     * @var \System\Reflection\Metadata\StringHandle
     */
    public $Name;

    /**
     * @var \System\Reflection\Metadata\BlobHandle
     */
    public $HashValue;

    /**
     * @return \System\Reflection\Metadata\CustomAttributeHandleCollection
     */
    public function GetCustomAttributes() {}

}
