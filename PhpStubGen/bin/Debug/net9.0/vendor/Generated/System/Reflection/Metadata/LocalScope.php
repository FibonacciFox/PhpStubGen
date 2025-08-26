<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.LocalScope
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class LocalScope extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\MethodDefinitionHandle
     */
    public $Method;

    /**
     * @var \System\Reflection\Metadata\ImportScopeHandle
     */
    public $ImportScope;

    /**
     * @var int
     */
    public $StartOffset;

    /**
     * @var int
     */
    public $Length;

    /**
     * @var int
     */
    public $EndOffset;

    /**
     * @return \System\Reflection\Metadata\LocalVariableHandleCollection
     */
    public function GetLocalVariables() {}

    /**
     * @return \System\Reflection\Metadata\LocalConstantHandleCollection
     */
    public function GetLocalConstants() {}

    /**
     * @return \System\Reflection\Metadata\LocalScopeHandleCollection\ChildrenEnumerator
     */
    public function GetChildren() {}

}
