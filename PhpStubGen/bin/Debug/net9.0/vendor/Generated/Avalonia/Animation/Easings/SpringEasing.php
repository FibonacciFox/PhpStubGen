<?php
declare(strict_types=1);

namespace Avalonia\Animation\Easings;

/**
 * Stub generated from .NET type Avalonia.Animation.Easings.SpringEasing
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Eases a  value using a user-defined spring formula.
 */
class SpringEasing extends \Avalonia\Animation\Easings\Easing
{
    /**
     * @var float
     * The spring mass.
     */
    public $Mass;

    /**
     * @var float
     * The spring stiffness.
     */
    public $Stiffness;

    /**
     * @var float
     * The spring damping.
     */
    public $Damping;

    /**
     * @var float
     * The spring initial velocity.
     */
    public $InitialVelocity;

    /**
     * @param float $progress
     * @return float
     */
    public function Ease($progress) {}

}
