<?php
declare(strict_types=1);

namespace Avalonia\Controls\Platform;

/**
 * Stub generated from .NET type Avalonia.Controls.Platform.ManagedDispatcherImpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ManagedDispatcherImpl implements \Avalonia\Threading\IControlledDispatcherImpl
{
    /**
     * @var bool
     */
    public $CurrentThreadIsLoopThread;

    /**
     * @var int
     */
    public $Now;

    /**
     * @var bool
     */
    public $CanQueryPendingInput;

    /**
     * @var bool
     */
    public $HasPendingInput;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Signaled->add(callable $callback);
     */
    public $Signaled;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Timer->add(callable $callback);
     */
    public $Timer;

    /**
     * @return void
     */
    public function Signal() {}

    /**
     * @param \System\Threading\CancellationToken $token
     * @return void
     */
    public function RunLoop($token) {}

}
