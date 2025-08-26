<?php
declare(strict_types=1);

namespace Avalonia\Animation;

/**
 * Stub generated from .NET type Avalonia.Animation.CrossFade
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a cross-fade animation between two s.
 */
class CrossFade implements \Avalonia\Animation\IPageTransition
{
    /**
     * @var \System\TimeSpan
     * Gets the duration of the animation.
     */
    public $Duration;

    /**
     * @var \Avalonia\Animation\Easings\Easing
     * Gets or sets element entrance easing.
     */
    public $FadeInEasing;

    /**
     * @var \Avalonia\Animation\Easings\Easing
     * Gets or sets element exit easing.
     */
    public $FadeOutEasing;

    /**
     * @param \Avalonia\Visual $from
     * @param \Avalonia\Visual $to
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \System\Threading\Tasks\Task
     */
    public function Start($from, $to, $cancellationToken) {}

}
