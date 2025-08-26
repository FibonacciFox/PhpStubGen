<?php
declare(strict_types=1);

namespace Avalonia\Automation\Provider;

/**
 * Stub generated from .NET type Avalonia.Automation.Provider.ISelectionItemProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Exposes methods and properties to support access by a UI Automation client to individual, selectable child controls of containers that implement .
 */
interface ISelectionItemProvider
{
    /**
     * @property bool $IsSelected Gets a value that indicates whether an item is selected.
     * @property \Avalonia\Automation\Provider\ISelectionProvider $SelectionContainer Gets the UI Automation provider that implements  and acts as the container for the calling object.
     */
    /**
     * Adds the current element to the collection of selected items.
     * @return void
     */
    public function AddToSelection();

    /**
     * Removes the current element from the collection of selected items.
     * @return void
     */
    public function RemoveFromSelection();

    /**
     * Clears any existing selection and then selects the current element.
     * @return void
     */
    public function Select();

}
