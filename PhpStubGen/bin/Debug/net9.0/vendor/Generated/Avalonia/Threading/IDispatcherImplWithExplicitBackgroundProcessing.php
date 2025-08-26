<?php
declare(strict_types=1);

namespace Avalonia\Threading;

/**
 * Stub generated from .NET type Avalonia.Threading.IDispatcherImplWithExplicitBackgroundProcessing
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IDispatcherImplWithExplicitBackgroundProcessing extends \Avalonia\Threading\IDispatcherImpl
{
    /**
     * @property \Pchp\Core\ClrEvent $ReadyForBackgroundProcessing
     */
    /**
     * @return void
     */
    public function RequestBackgroundProcessing();

}
