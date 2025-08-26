<?php
declare(strict_types=1);

namespace Avalonia\Animation;

/**
 * Stub generated from .NET type Avalonia.Animation.Animation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Tracks the progress of an animation.
 */
class Animation extends \Avalonia\AvaloniaObject implements \Avalonia\Animation\IAnimation
{
    /**
     * @var \System\TimeSpan
     * Gets or sets the active time of this animation.
     */
    public $Duration;

    /**
     * @var \Avalonia\Animation\IterationCount
     * Gets or sets the repeat count for this animation.
     */
    public $IterationCount;

    /**
     * @var \Avalonia\Animation\PlaybackDirection
     * Gets or sets the playback direction for this animation.
     */
    public $PlaybackDirection;

    /**
     * @var \Avalonia\Animation\FillMode
     * Gets or sets the value fill mode for this animation.
     */
    public $FillMode;

    /**
     * @var \Avalonia\Animation\Easings\Easing
     * Gets or sets the easing function to be used for this animation.
     */
    public $Easing;

    /**
     * @var \System\TimeSpan
     * Gets or sets the initial delay time for this animation.
     */
    public $Delay;

    /**
     * @var \System\TimeSpan
     * Gets or sets the delay time in between iterations.
     */
    public $DelayBetweenIterations;

    /**
     * @var float
     * Gets or sets the speed multiple for this animation.
     */
    public $SpeedRatio;

    /**
     * @var \Avalonia\Animation\KeyFrames
     * Gets the children of the .
     */
    public $Children;

    /**
     * @method void SetAnimator(\Avalonia\Animation\IAnimationSetter $setter, \Avalonia\Animation\ICustomAnimator $value)
     */
    /**
     * Sets the value of the Animator attached property for a setter.
     * @param \Avalonia\Animation\IAnimationSetter $setter The animation setter.
     * @param \Avalonia\Animation\CustomAnimatorBase $value The property animator value.
     * @return void
     */
    public static function SetAnimator($setter, $value) {}

    /**
     * @param \Avalonia\Animation\Animatable $control
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \System\Threading\Tasks\Task
     */
    public function RunAsync($control, $cancellationToken = null) {}

}
