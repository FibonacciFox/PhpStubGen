<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IPlatformThreadingInterface
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides platform-specific services relating to threading.
 */
interface IPlatformThreadingInterface
{
    /**
     * @property bool $CurrentThreadIsLoopThread
     * @property \Pchp\Core\ClrEvent $Signaled
     */
    /**
     * Starts a timer.
     * @param \Avalonia\Threading\DispatcherPriority $priority
     * @param \System\TimeSpan $interval The interval.
     * @param \System\Action $tick The action to call on each tick.
     * @return \System\IDisposable An  used to stop the timer.
     */
    public function StartTimer($priority, $interval, $tick);

    /**
     * @param \Avalonia\Threading\DispatcherPriority $priority
     * @return void
     */
    public function Signal($priority);

}
