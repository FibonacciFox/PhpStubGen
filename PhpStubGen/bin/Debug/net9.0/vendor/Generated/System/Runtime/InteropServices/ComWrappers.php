<?php
declare(strict_types=1);

namespace System\Runtime\InteropServices;

/**
 * Stub generated from .NET type System.Runtime.InteropServices.ComWrappers
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ComWrappers
{
    /**
     * @method \System\Object GetOrRegisterObjectForComInstance(\System\IntPtr $externalComObject, \System\Runtime\InteropServices\CreateObjectFlags $flags, \System\Object $wrapper, \System\IntPtr $inner)
     */
    /**
     * @param \System\Object $instance
     * @param \System\Runtime\InteropServices\CreateComInterfaceFlags $flags
     * @return \System\IntPtr
     */
    public function GetOrCreateComInterfaceForObject($instance, $flags) {}

    /**
     * @param \System\IntPtr $externalComObject
     * @param \System\Runtime\InteropServices\CreateObjectFlags $flags
     * @return \System\Object
     */
    public function GetOrCreateObjectForComInstance($externalComObject, $flags) {}

    /**
     * @param \System\IntPtr $externalComObject
     * @param \System\Runtime\InteropServices\CreateObjectFlags $flags
     * @param \System\Object $wrapper
     * @return \System\Object
     */
    public function GetOrRegisterObjectForComInstance($externalComObject, $flags, $wrapper) {}

    /**
     * @param \System\Runtime\InteropServices\ComWrappers $instance
     * @return void
     */
    public static function RegisterForTrackerSupport($instance) {}

    /**
     * @param \System\Runtime\InteropServices\ComWrappers $instance
     * @return void
     */
    public static function RegisterForMarshalling($instance) {}

}
