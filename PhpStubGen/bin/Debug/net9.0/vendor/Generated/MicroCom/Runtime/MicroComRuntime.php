<?php
declare(strict_types=1);

namespace MicroCom\Runtime;

/**
 * Stub generated from .NET type MicroCom.Runtime.MicroComRuntime
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class MicroComRuntime
{
    /**
     * @param \System\Type $t
     * @param \System\IntPtr $vtable
     * @return void
     */
    public static function RegisterVTable($t, $vtable) {}

    /**
     * @param \System\Type $type
     * @return \System\Guid
     */
    public static function GetGuidFor($type) {}

    /**
     * @param \System\Type $type
     * @param \System\IntPtr $pObject
     * @param bool $ownsHandle
     * @return \System\Object
     */
    public static function CreateProxyFor($type, $pObject, $ownsHandle) {}

    /**
     * @param \System\IntPtr $ccw
     * @return \System\Object
     */
    public static function GetObjectFromCcw($ccw) {}

    /**
     * @param \MicroCom\Runtime\IUnknown $obj
     * @return bool
     */
    public static function IsComWrapper($obj) {}

    /**
     * @param \MicroCom\Runtime\IUnknown $obj
     * @return \System\Object
     */
    public static function TryUnwrapManagedObject($obj) {}

    /**
     * @param \System\Object $target
     * @param \System\Exception $e
     * @return void
     */
    public static function UnhandledException($target, $e) {}

    /**
     * @param \MicroCom\Runtime\IUnknown $unknown
     * @return void
     */
    public static function UnsafeAddRef($unknown) {}

    /**
     * @param \MicroCom\Runtime\IUnknown $unknown
     * @return void
     */
    public static function UnsafeRelease($unknown) {}

}
