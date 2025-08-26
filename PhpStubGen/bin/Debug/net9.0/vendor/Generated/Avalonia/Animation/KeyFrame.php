<?php
declare(strict_types=1);

namespace Avalonia\Animation;

/**
 * Stub generated from .NET type Avalonia.Animation.KeyFrame
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Stores data regarding a specific key point and value in an animation.
 */
class KeyFrame extends \Avalonia\AvaloniaObject
{
    /**
     * @var \System\TimeSpan
     * Gets or sets the key time of this .
     */
    public $KeyTime;

    /**
     * @var \Avalonia\Animation\Cue
     * Gets or sets the cue of this .
     */
    public $Cue;

    /**
     * @var \Avalonia\Animation\KeySpline
     * Gets or sets the KeySpline of this .
     */
    public $KeySpline;

}
