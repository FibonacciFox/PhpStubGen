<?php
declare(strict_types=1);

namespace System\Runtime\InteropServices\Marshalling;

/**
 * Stub generated from .NET type System.Runtime.InteropServices.Marshalling.ComObject
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ComObject implements \System\Runtime\InteropServices\IDynamicInterfaceCastable, \System\Runtime\InteropServices\Marshalling\IUnmanagedVirtualMethodTableProvider, \System\Runtime\InteropServices\Marshalling\ComImportInteropInterfaceDetailsStrategy\IComImportAdapter
{
    /**
     * @return void
     */
    public function FinalRelease() {}

    /**
     * @param \System\RuntimeTypeHandle $interfaceType
     * @param bool $throwIfNotImplemented
     * @return bool
     */
    public function IsInterfaceImplemented($interfaceType, $throwIfNotImplemented) {}

    /**
     * @param \System\RuntimeTypeHandle $interfaceType
     * @return \System\RuntimeTypeHandle
     */
    public function GetInterfaceImplementation($interfaceType) {}

    /**
     * @param \System\Type $type
     * @return \System\Runtime\InteropServices\Marshalling\VirtualMethodTableInfo
     */
    public function GetVirtualMethodTableInfoForKey($type) {}

    /**
     * @return \System\Object
     */
    public function GetRuntimeCallableWrapper() {}

}
