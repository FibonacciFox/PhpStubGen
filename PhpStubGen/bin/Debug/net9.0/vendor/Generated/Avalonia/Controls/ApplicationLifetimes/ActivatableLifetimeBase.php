<?php
declare(strict_types=1);

namespace Avalonia\Controls\ApplicationLifetimes;

/**
 * Stub generated from .NET type Avalonia.Controls.ApplicationLifetimes.ActivatableLifetimeBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ActivatableLifetimeBase implements \Avalonia\Controls\ApplicationLifetimes\IActivatableLifetime
{
    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Activated->add(callable $callback);
     */
    public $Activated;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Deactivated->add(callable $callback);
     */
    public $Deactivated;

    /**
     * @return bool
     */
    public function TryLeaveBackground() {}

    /**
     * @return bool
     */
    public function TryEnterBackground() {}

}
