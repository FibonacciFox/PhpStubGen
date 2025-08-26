<?php
declare(strict_types=1);

namespace System\Runtime\InteropServices;

/**
 * Stub generated from .NET type System.Runtime.InteropServices.IDynamicInterfaceCastable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IDynamicInterfaceCastable
{
    /**
     * @param \System\RuntimeTypeHandle $interfaceType
     * @param bool $throwIfNotImplemented
     * @return bool
     */
    public function IsInterfaceImplemented($interfaceType, $throwIfNotImplemented);

    /**
     * @param \System\RuntimeTypeHandle $interfaceType
     * @return \System\RuntimeTypeHandle
     */
    public function GetInterfaceImplementation($interfaceType);

}
