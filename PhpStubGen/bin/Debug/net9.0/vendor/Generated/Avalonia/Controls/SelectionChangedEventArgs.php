<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.SelectionChangedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides data for the  event.
 */
class SelectionChangedEventArgs extends \Avalonia\Interactivity\RoutedEventArgs
{
    /**
     * @var \System\Collections\IList
     * Gets the items that were added to the selection.
     */
    public $AddedItems;

    /**
     * @var \System\Collections\IList
     * Gets the items that were removed from the selection.
     */
    public $RemovedItems;

}
