<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.ScrollChangedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes a change in scrolling state.
 */
class ScrollChangedEventArgs extends \Avalonia\Interactivity\RoutedEventArgs
{
    /**
     * @var \Avalonia\Vector
     * Gets the change to the value of .
     */
    public $ExtentDelta;

    /**
     * @var \Avalonia\Vector
     * Gets the change to the value of .
     */
    public $OffsetDelta;

    /**
     * @var \Avalonia\Vector
     * Gets the change to the value of .
     */
    public $ViewportDelta;

}
