<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.HoldingRoutedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class HoldingRoutedEventArgs extends \Avalonia\Interactivity\RoutedEventArgs
{
    /**
     * @var \Avalonia\Input\HoldingState
     * Gets the state of the  event.
     */
    public $HoldingState;

    /**
     * @var \Avalonia\Point
     * Gets the location of the touch, mouse, or pen/stylus contact.
     */
    public $Position;

    /**
     * @var \Avalonia\Input\PointerType
     * Gets the pointer type of the input source.
     */
    public $PointerType;

}
