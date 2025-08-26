<?php
declare(strict_types=1);

namespace Avalonia\PropertyStore;

/**
 * Stub generated from .NET type Avalonia.PropertyStore.IValueEntry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an untyped value entry in a .
 */
interface IValueEntry
{
    /**
     * @property \Avalonia\AvaloniaProperty $Property Gets the property that this value applies to.
     */
    /**
     * Checks whether the entry has a value, starting the entry if necessary.
     * @return bool
     */
    public function HasValue();

    /**
     * Gets the value associated with the entry.
     * @return \System\Object
     */
    public function GetValue();

    /**
     * Called when the value entry is removed from the value store.
     * @return void
     */
    public function Unsubscribe();

}
