<?php
declare(strict_types=1);

namespace Avalonia\Threading;

/**
 * Stub generated from .NET type Avalonia.Threading.AvaloniaSynchronizationContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * SynchronizationContext to be used on main thread
 */
class AvaloniaSynchronizationContext extends \System\Threading\SynchronizationContext
{
    /**
     * @var bool
     * Controls if SynchronizationContext should be installed in InstallIfNeeded. Used by Designer.
     */
    public static $AutoInstall;

    /**
     * @method \Avalonia\Threading\AvaloniaSynchronizationContext\RestoreContext Ensure(\Avalonia\Threading\Dispatcher $dispatcher, \Avalonia\Threading\DispatcherPriority $priority)
     */
    /**
     * Installs synchronization context in current thread
     * @return void
     */
    public static function InstallIfNeeded() {}

    /**
     * @param \System\Threading\SendOrPostCallback $d
     * @param \System\Object $state
     * @return void
     */
    public function Post($d, $state) {}

    /**
     * @param \System\Threading\SendOrPostCallback $d
     * @param \System\Object $state
     * @return void
     */
    public function Send($d, $state) {}

    /**
     * @param array $waitHandles
     * @param bool $waitAll
     * @param int $millisecondsTimeout
     * @return int
     */
    public function Wait($waitHandles, $waitAll, $millisecondsTimeout) {}

    /**
     * @param \Avalonia\Threading\DispatcherPriority $priority
     * @return \Avalonia\Threading\AvaloniaSynchronizationContext\RestoreContext
     */
    public static function Ensure($priority) {}

}
