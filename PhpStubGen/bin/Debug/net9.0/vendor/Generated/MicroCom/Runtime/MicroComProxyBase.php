<?php
declare(strict_types=1);

namespace MicroCom\Runtime;

/**
 * Stub generated from .NET type MicroCom.Runtime.MicroComProxyBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MicroComProxyBase extends \System\Runtime\ConstrainedExecution\CriticalFinalizerObject implements \MicroCom\Runtime\IUnknown
{
    /**
     * @var \System\IntPtr
     */
    public $NativePointer;

    /**
     * @var bool
     */
    public $IsDisposed;

    /**
     * @var bool
     */
    public $OwnsHandle;

    /**
     * @return void
     */
    public function AddRef() {}

    /**
     * @return void
     */
    public function Release() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return void
     */
    public function EnsureOwned() {}

}
