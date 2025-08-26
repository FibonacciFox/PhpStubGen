<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Carousel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An items control that displays its items as pages that fill the control.
 */
class Carousel extends \Avalonia\Controls\Primitives\SelectingItemsControl
{
    /**
     * @var \Avalonia\Animation\IPageTransition
     * Gets or sets the transition to use when moving between pages.
     */
    public $PageTransition;

    /**
     * Moves to the next item in the carousel.
     * @return void
     */
    public function Next() {}

    /**
     * Moves to the previous item in the carousel.
     * @return void
     */
    public function Previous() {}

}
