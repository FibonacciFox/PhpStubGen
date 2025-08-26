<?php
declare(strict_types=1);

namespace Avalonia\Input\Raw;

/**
 * Stub generated from .NET type Avalonia.Input.Raw.RawInputEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A raw input event.
 */
class RawInputEventArgs extends \System\EventArgs
{
    /**
     * @var \Avalonia\Input\IInputDevice
     * Gets the associated device.
     */
    public $Device;

    /**
     * @var \Avalonia\Input\IInputRoot
     * Gets the root from which the event originates.
     */
    public $Root;

    /**
     * @var bool
     * Gets or sets a value indicating whether the event was handled.
     */
    public $Handled;

    /**
     * @var int
     * Gets the timestamp associated with the event.
     */
    public $Timestamp;

}
