<?php
declare(strict_types=1);

namespace System\Runtime\InteropServices\Marshalling;

/**
 * Stub generated from .NET type System.Runtime.InteropServices.Marshalling.IUnmanagedVirtualMethodTableProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IUnmanagedVirtualMethodTableProvider
{
    /**
     * @param \System\Type $type
     * @return \System\Runtime\InteropServices\Marshalling\VirtualMethodTableInfo
     */
    public function GetVirtualMethodTableInfoForKey($type);

}
