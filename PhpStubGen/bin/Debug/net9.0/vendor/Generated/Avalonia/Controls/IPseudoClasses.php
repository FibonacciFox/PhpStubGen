<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.IPseudoClasses
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Exposes an interface for setting pseudoclasses on a  collection.
 */
interface IPseudoClasses
{
    /**
     * Adds a pseudoclass to the collection.
     * @param string $name The pseudoclass name.
     * @return void
     */
    public function Add($name);

    /**
     * Removes a pseudoclass from the collection.
     * @param string $name The pseudoclass name.
     * @return bool
     */
    public function Remove($name);

    /**
     * Returns whether a pseudoclass is present in the collection.
     * @param string $name The pseudoclass name.
     * @return bool Whether the pseudoclass is present.
     */
    public function Contains($name);

}
