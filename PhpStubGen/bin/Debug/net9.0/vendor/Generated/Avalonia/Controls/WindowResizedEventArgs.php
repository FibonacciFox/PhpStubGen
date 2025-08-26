<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.WindowResizedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides data for the  event.
 */
class WindowResizedEventArgs extends \System\EventArgs
{
    /**
     * @var \Avalonia\Size
     * Gets the new client size of the window in device-independent pixels.
     */
    public $ClientSize;

    /**
     * @var \Avalonia\Controls\WindowResizeReason
     * Gets the reason for the resize.
     */
    public $Reason;

}
