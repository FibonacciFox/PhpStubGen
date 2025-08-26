<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.TransitioningContentControl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Displays  according to an , using a  to move between the old and new content.
 */
class TransitioningContentControl extends \Avalonia\Controls\ContentControl
{
    /**
     * @var \Avalonia\Animation\IPageTransition
     * Gets or sets the animation played when content appears and disappears.
     */
    public $PageTransition;

    /**
     * @var bool
     * Gets or sets a value indicating whether the control will be animated in the reverse direction.
     */
    public $IsTransitionReversed;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the old content isn't needed anymore by the control, because the transition has completed.
     * Use: $hook = $this->TransitionCompleted->add(callable $callback);
     */
    public $TransitionCompleted;

}
