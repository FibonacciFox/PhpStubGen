<?php
declare(strict_types=1);

namespace Avalonia\Animation;

/**
 * Stub generated from .NET type Avalonia.Animation.IPageTransition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Interface for animations that transition between two pages.
 */
interface IPageTransition
{
    /**
     * Starts the animation.
     * @param \Avalonia\Visual $from The control that is being transitioned away from. May be null.
     * @param \Avalonia\Visual $to The control that is being transitioned to. May be null.
     * @param bool $forward If the animation is bidirectional, controls the direction of the animation.
     * @param \System\Threading\CancellationToken $cancellationToken Animation cancellation.
     * @return \System\Threading\Tasks\Task A  that tracks the progress of the animation.
     */
    public function Start($from, $to, $forward, $cancellationToken);

}
