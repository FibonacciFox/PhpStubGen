<?php
declare(strict_types=1);

namespace Avalonia\Rendering;

/**
 * Stub generated from .NET type Avalonia.Rendering.DefaultRenderTimer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a default render timer that uses a standard timer.
 */
class DefaultRenderTimer implements \Avalonia\Rendering\IRenderTimer
{
    /**
     * @var int
     * Gets the number of frames per second at which the loop runs.
     */
    public $FramesPerSecond;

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
