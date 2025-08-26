<?php
declare(strict_types=1);

namespace System\Runtime\InteropServices\Marshalling;

/**
 * Stub generated from .NET type System.Runtime.InteropServices.Marshalling.IIUnknownInterfaceDetailsStrategy
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IIUnknownInterfaceDetailsStrategy
{
    /**
     * @param \System\RuntimeTypeHandle $type
     * @return \System\Runtime\InteropServices\Marshalling\IIUnknownDerivedDetails
     */
    public function GetIUnknownDerivedDetails($type);

    /**
     * @param \System\RuntimeTypeHandle $type
     * @return \System\Runtime\InteropServices\Marshalling\IComExposedDetails
     */
    public function GetComExposedTypeDetails($type);

}
