<?php
declare(strict_types=1);

namespace Avalonia\Input\Raw;

/**
 * Stub generated from .NET type Avalonia.Input.Raw.RawPointerEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A raw mouse event.
 */
class RawPointerEventArgs extends \Avalonia\Input\Raw\RawInputEventArgs
{
    /**
     * @var int
     * Gets the raw pointer identifier.
     */
    public $RawPointerId;

    /**
     * @var \Avalonia\Input\Raw\RawPointerPoint
     * Gets the pointer properties and position, in client DIPs.
     */
    public $Point;

    /**
     * @var \Avalonia\Point
     * Gets the mouse position, in client DIPs.
     */
    public $Position;

    /**
     * @var \Avalonia\Input\Raw\RawPointerEventType
     * Gets the type of the event.
     */
    public $Type;

    /**
     * @var \Avalonia\Input\RawInputModifiers
     * Gets the input modifiers.
     */
    public $InputModifiers;

}
