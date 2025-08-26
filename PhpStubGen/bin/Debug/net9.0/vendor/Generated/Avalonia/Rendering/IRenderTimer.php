<?php
declare(strict_types=1);

namespace Avalonia\Rendering;

/**
 * Stub generated from .NET type Avalonia.Rendering.IRenderTimer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the interface implemented by an application render timer.
 */
interface IRenderTimer
{
    /**
     * @property bool $RunsInBackground Indicates if the timer ticks on a non-UI thread
     * @property \Pchp\Core\ClrEvent $Tick Raised when the render timer ticks to signal a new frame should be drawn.
     */
}
