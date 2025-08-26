<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.ScrollGestureEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ScrollGestureEventArgs extends \Avalonia\Interactivity\RoutedEventArgs
{
    /**
     * @var int
     */
    public $Id;

    /**
     * @var \Avalonia\Vector
     */
    public $Delta;

    /**
     * @var bool
     * When set the ScrollGestureRecognizer should stop its current active scroll gesture.
     */
    public $ShouldEndScrollGesture;

    /**
     * @return int
     */
    public static function GetNextFreeId() {}

}
