<?php
declare(strict_types=1);

namespace Avalonia\Controls\Platform;

/**
 * Stub generated from .NET type Avalonia.Controls.Platform.IInputPane
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Listener for the platform's input pane(eg, software keyboard). Provides access to the input pane height and state.
 */
interface IInputPane
{
    /**
     * @property \Avalonia\Controls\Platform\InputPaneState $State The current input pane state.
     * @property \Avalonia\Rect $OccludedRect The current input pane bounds.
     * @property \Pchp\Core\ClrEvent $StateChanged Occurs when the input pane's state has changed.
     */
}
