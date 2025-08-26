<?php
declare(strict_types=1);

namespace Avalonia\Animation\Easings;

/**
 * Stub generated from .NET type Avalonia.Animation.Easings.SplineEasing
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Eases a  value using a user-defined cubic bezier curve. Good for custom easing functions that doesn't quite fit with the built-in ones.
 */
class SplineEasing extends \Avalonia\Animation\Easings\Easing
{
    /**
     * @var float
     * X coordinate of the first control point
     */
    public $X1;

    /**
     * @var float
     * Y coordinate of the first control point
     */
    public $Y1;

    /**
     * @var float
     * X coordinate of the second control point
     */
    public $X2;

    /**
     * @var float
     * Y coordinate of the second control point
     */
    public $Y2;

    /**
     * @param float $progress
     * @return float
     */
    public function Ease($progress) {}

}
