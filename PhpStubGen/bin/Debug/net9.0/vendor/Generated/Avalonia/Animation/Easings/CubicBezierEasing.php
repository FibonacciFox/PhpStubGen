<?php
declare(strict_types=1);

namespace Avalonia\Animation\Easings;

/**
 * Stub generated from .NET type Avalonia.Animation.Easings.CubicBezierEasing
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class CubicBezierEasing implements \Avalonia\Animation\Easings\IEasing
{
    /**
     * @var \Avalonia\Point
     */
    public $ControlPoint2;

    /**
     * @var \Avalonia\Point
     */
    public $ControlPoint1;

    /**
     * Returns the value of the transition for the specified progress.
     * @param float $progress
     * @return float
     */
    public function Ease($progress) {}

}
