<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.MemberReference
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MemberReference extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\EntityHandle
     */
    public $Parent;

    /**
     * @var \System\Reflection\Metadata\StringHandle
     */
    public $Name;

    /**
     * @var \System\Reflection\Metadata\BlobHandle
     */
    public $Signature;

    /**
     * @return \System\Reflection\Metadata\MemberReferenceKind
     */
    public function GetKind() {}

    /**
     * @return \System\Reflection\Metadata\CustomAttributeHandleCollection
     */
    public function GetCustomAttributes() {}

}
