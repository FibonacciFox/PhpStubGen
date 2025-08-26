<?php
declare(strict_types=1);

namespace Avalonia\Animation;

/**
 * Stub generated from .NET type Avalonia.Animation.PageSlide
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Transitions between two pages by sliding them horizontally or vertically.
 */
class PageSlide implements \Avalonia\Animation\IPageTransition
{
    /**
     * @var \System\TimeSpan
     * Gets the duration of the animation.
     */
    public $Duration;

    /**
     * @var \Avalonia\Animation\PageSlide\SlideAxis
     * Gets the orientation of the animation.
     */
    public $Orientation;

    /**
     * @var \Avalonia\Animation\Easings\Easing
     * Gets or sets element entrance easing.
     */
    public $SlideInEasing;

    /**
     * @var \Avalonia\Animation\Easings\Easing
     * Gets or sets element exit easing.
     */
    public $SlideOutEasing;

    /**
     * @param \Avalonia\Visual $from
     * @param \Avalonia\Visual $to
     * @param bool $forward
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \System\Threading\Tasks\Task
     */
    public function Start($from, $to, $forward, $cancellationToken) {}

}
