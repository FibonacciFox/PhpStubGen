<?php
declare(strict_types=1);

namespace Avalonia\Rendering;

/**
 * Stub generated from .NET type Avalonia.Rendering.ThreadProxyRenderTimer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ThreadProxyRenderTimer implements \Avalonia\Rendering\IRenderTimer
{
    /**
     * @var bool
     */
    public $RunsInBackground;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Tick->add(callable $callback);
     */
    public $Tick;

    /**
     * @return bool
     */
    public function get_RunsInBackground() {}

}
