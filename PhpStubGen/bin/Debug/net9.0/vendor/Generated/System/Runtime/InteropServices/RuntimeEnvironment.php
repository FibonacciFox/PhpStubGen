<?php
declare(strict_types=1);

namespace System\Runtime\InteropServices;

/**
 * Stub generated from .NET type System.Runtime.InteropServices.RuntimeEnvironment
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class RuntimeEnvironment
{
    /**
     * @var string
     */
    public static $SystemConfigurationFile;

    /**
     * @param \System\Reflection\Assembly $a
     * @return bool
     */
    public static function FromGlobalAccessCache($a) {}

    /**
     * @return string
     */
    public static function GetRuntimeDirectory() {}

    /**
     * @param \System\Guid $clsid
     * @param \System\Guid $riid
     * @return \System\IntPtr
     */
    public static function GetRuntimeInterfaceAsIntPtr($clsid, $riid) {}

    /**
     * @param \System\Guid $clsid
     * @param \System\Guid $riid
     * @return \System\Object
     */
    public static function GetRuntimeInterfaceAsObject($clsid, $riid) {}

    /**
     * @return string
     */
    public static function GetSystemVersion() {}

}
