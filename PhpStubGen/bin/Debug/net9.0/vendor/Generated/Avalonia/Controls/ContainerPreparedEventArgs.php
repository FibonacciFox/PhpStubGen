<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.ContainerPreparedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides data for the  event.
 */
class ContainerPreparedEventArgs extends \System\EventArgs
{
    /**
     * @var \Avalonia\Controls\Control
     * Gets the prepared container.
     */
    public $Container;

    /**
     * @var int
     * Gets the index of the item the container was prepared for.
     */
    public $Index;

}
