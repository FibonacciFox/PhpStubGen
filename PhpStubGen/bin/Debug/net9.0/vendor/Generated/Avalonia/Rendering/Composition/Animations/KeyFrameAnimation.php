<?php
declare(strict_types=1);

namespace Avalonia\Rendering\Composition\Animations;

/**
 * Stub generated from .NET type Avalonia.Rendering.Composition.Animations.KeyFrameAnimation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A time-based animation with one or more key frames. These frames are markers, allowing developers to specify values at specific times for the animating property. KeyFrame animations can be further customized by specifying how the animation interpolates between keyframes.
 */
abstract class KeyFrameAnimation extends \Avalonia\Rendering\Composition\Animations\CompositionAnimation
{
    /**
     * @var \Avalonia\Rendering\Composition\Animations\AnimationDelayBehavior
     * The delay behavior of the key frame animation.
     */
    public $DelayBehavior;

    /**
     * @var \System\TimeSpan
     * Delay before the animation starts after  is called.
     */
    public $DelayTime;

    /**
     * @var \Avalonia\Animation\PlaybackDirection
     * The direction the animation is playing. The Direction property allows you to drive your animation from start to end or end to start or alternate between start and end or end to start if animation has an  greater than one. This gives an easy way for customizing animation definitions.
     */
    public $Direction;

    /**
     * @var \System\TimeSpan
     * The duration of the animation. Minimum allowed value is 1ms and maximum allowed value is 24 days.
     */
    public $Duration;

    /**
     * @var \Avalonia\Rendering\Composition\Animations\AnimationIterationBehavior
     * The iteration behavior for the key frame animation.
     */
    public $IterationBehavior;

    /**
     * @var int
     * The number of times to repeat the key frame animation.
     */
    public $IterationCount;

    /**
     * @var \Avalonia\Rendering\Composition\Animations\AnimationStopBehavior
     * Specifies how to set the property value when animation is stopped
     */
    public $StopBehavior;

    /**
     * Inserts an expression keyframe.
     * @param float $normalizedProgressKey The time the key frame should occur at, expressed as a percentage of the animation Duration. Allowed value is from 0.0 to 1.0.
     * @param string $value The expression used to calculate the value of the key frame.
     * @param \Avalonia\Animation\Easings\Easing $easingFunction The easing function to use when interpolating between frames.
     * @return void
     */
    public function InsertExpressionKeyFrame($normalizedProgressKey, $value, $easingFunction = null) {}

}
