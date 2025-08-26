<?php
declare(strict_types=1);

namespace Avalonia\Data;

/**
 * Stub generated from .NET type Avalonia.Data.RelativeSource
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes the location of a binding source, relative to the binding target.
 */
class RelativeSource
{
    /**
     * @var int
     * Gets the level of ancestor to look for when in   mode.
     */
    public $AncestorLevel;

    /**
     * @var \System\Type
     * Gets the type of ancestor to look for when in   mode.
     */
    public $AncestorType;

    /**
     * @var \Avalonia\Data\RelativeSourceMode
     * Gets or sets a value that describes the type of relative source lookup.
     */
    public $Mode;

    /**
     * @var \Avalonia\Data\TreeType
     */
    public $Tree;

}
