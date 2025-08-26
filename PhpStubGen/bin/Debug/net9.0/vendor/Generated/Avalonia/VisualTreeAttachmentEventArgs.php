<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.VisualTreeAttachmentEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Holds the event arguments for the  and events.
 */
class VisualTreeAttachmentEventArgs extends \System\EventArgs
{
    /**
     * @var \Avalonia\Visual
     * Gets the parent that the visual is being attached to or detached from.
     */
    public $Parent;

    /**
     * @var \Avalonia\Rendering\IRenderRoot
     * Gets the root of the visual tree that the visual is being attached to or detached from.
     */
    public $Root;

}
