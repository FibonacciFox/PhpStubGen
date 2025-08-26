<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.ContainerIndexChangedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides data for the  event.
 */
class ContainerIndexChangedEventArgs extends \System\EventArgs
{
    /**
     * @var \Avalonia\Controls\Control
     * Get the container for which the index changed.
     */
    public $Container;

    /**
     * @var int
     * Gets the index of the container after the change.
     */
    public $NewIndex;

    /**
     * @var int
     * Gets the index of the container before the change.
     */
    public $OldIndex;

}
