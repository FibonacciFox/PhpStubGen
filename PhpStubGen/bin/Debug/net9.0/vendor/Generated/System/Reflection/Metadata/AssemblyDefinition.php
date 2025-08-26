<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.AssemblyDefinition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class AssemblyDefinition extends \System\ValueType
{
    /**
     * @var \System\Reflection\AssemblyHashAlgorithm
     */
    public $HashAlgorithm;

    /**
     * @var \System\Version
     */
    public $Version;

    /**
     * @var \System\Reflection\AssemblyFlags
     */
    public $Flags;

    /**
     * @var \System\Reflection\Metadata\StringHandle
     */
    public $Name;

    /**
     * @var \System\Reflection\Metadata\StringHandle
     */
    public $Culture;

    /**
     * @var \System\Reflection\Metadata\BlobHandle
     */
    public $PublicKey;

    /**
     * @return \System\Reflection\AssemblyName
     */
    public function GetAssemblyName() {}

    /**
     * @return \System\Reflection\Metadata\CustomAttributeHandleCollection
     */
    public function GetCustomAttributes() {}

    /**
     * @return \System\Reflection\Metadata\DeclarativeSecurityAttributeHandleCollection
     */
    public function GetDeclarativeSecurityAttributes() {}

}
