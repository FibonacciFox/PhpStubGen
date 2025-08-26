<?php
declare(strict_types=1);

namespace Avalonia\Controls\Utils;

/**
 * Stub generated from .NET type Avalonia.Controls.Utils.ISelectionAdapter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines an item collection, selection members, and key handling for the selection adapter contained in the drop-down portion of an control.
 */
interface ISelectionAdapter
{
    /**
     * @property \System\Object $SelectedItem Gets or sets the selected item.
     * @property \System\Collections\IEnumerable $ItemsSource Gets or sets a collection that is used to generate content for the selection adapter.
     * @property \Pchp\Core\ClrEvent $SelectionChanged Occurs when the  property value changes.
     * @property \Pchp\Core\ClrEvent $Commit Occurs when a selected item is not cancelled and is committed as the selected item.
     * @property \Pchp\Core\ClrEvent $Cancel Occurs when a selection has been canceled.
     */
    /**
     * Provides handling for the event that occurs when a key is pressed while the drop-down portion of the has focus.
     * @param \Avalonia\Input\KeyEventArgs $e A that contains data about the event.
     * @return void
     */
    public function HandleKeyDown($e);

}
