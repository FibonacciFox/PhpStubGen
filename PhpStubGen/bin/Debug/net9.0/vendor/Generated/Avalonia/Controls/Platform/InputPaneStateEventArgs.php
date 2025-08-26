<?php
declare(strict_types=1);

namespace Avalonia\Controls\Platform;

/**
 * Stub generated from .NET type Avalonia.Controls.Platform.InputPaneStateEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides state change information about the input pane.
 */
class InputPaneStateEventArgs extends \System\EventArgs
{
    /**
     * @var \Avalonia\Controls\Platform\InputPaneState
     * The new state of the input pane
     */
    public $NewState;

    /**
     * @var \Avalonia\Rect
     * The final bounds of the input pane.
     */
    public $EndRect;

    /**
     * @var \System\TimeSpan
     * The duration of the input pane's state change animation.
     */
    public $AnimationDuration;

    /**
     * @var \Avalonia\Animation\Easings\IEasing
     * The easing of the input pane's state changed animation.
     */
    public $Easing;

}
