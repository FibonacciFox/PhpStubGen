<?php
declare(strict_types=1);

namespace Avalonia\Threading;

/**
 * Stub generated from .NET type Avalonia.Threading.IDispatcherImpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IDispatcherImpl
{
    /**
     * @property bool $CurrentThreadIsLoopThread
     * @property int $Now
     * @property \Pchp\Core\ClrEvent $Signaled
     * @property \Pchp\Core\ClrEvent $Timer
     */
    /**
     * @return void
     */
    public function Signal();

}
