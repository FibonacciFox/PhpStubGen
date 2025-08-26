<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.WindowClosingEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides data for the  event.
 */
class WindowClosingEventArgs extends \System\ComponentModel\CancelEventArgs
{
    /**
     * @var \Avalonia\Controls\WindowCloseReason
     * Gets a value that indicates why the window is being closed.
     */
    public $CloseReason;

    /**
     * @var bool
     * Gets a value indicating whether the window is being closed programmatically.
     */
    public $IsProgrammatic;

}
