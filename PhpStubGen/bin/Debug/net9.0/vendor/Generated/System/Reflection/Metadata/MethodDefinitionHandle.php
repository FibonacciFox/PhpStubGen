<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.MethodDefinitionHandle
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MethodDefinitionHandle extends \System\ValueType
{
    /**
     * @var bool
     */
    public $IsNil;

    /**
     * @method bool Equals(\System\Reflection\Metadata\MethodDefinitionHandle $other)
     */
    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return \System\Reflection\Metadata\MethodDebugInformationHandle
     */
    public function ToDebugInformationHandle() {}

}
