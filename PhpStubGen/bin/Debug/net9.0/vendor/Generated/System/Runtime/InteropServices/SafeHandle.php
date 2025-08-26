<?php
declare(strict_types=1);

namespace System\Runtime\InteropServices;

/**
 * Stub generated from .NET type System.Runtime.InteropServices.SafeHandle
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class SafeHandle extends \System\Runtime\ConstrainedExecution\CriticalFinalizerObject implements \System\IDisposable
{
    /**
     * @var bool
     */
    public $IsClosed;

    /**
     * @var bool
     */
    public $IsInvalid;

    /**
     * @return \System\IntPtr
     */
    public function DangerousGetHandle() {}

    /**
     * @return void
     */
    public function Close() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return void
     */
    public function SetHandleAsInvalid() {}

    /**
     * @return void
     */
    public function DangerousRelease() {}

}
