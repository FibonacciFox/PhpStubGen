<?php
declare(strict_types=1);

namespace Avalonia\LogicalTree;

/**
 * Stub generated from .NET type Avalonia.LogicalTree.IChildIndexProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Child's index and total count information provider used by list-controls (ListBox, StackPanel, etc.)
 */
interface IChildIndexProvider
{
    /**
     * @property \Pchp\Core\ClrEvent $ChildIndexChanged Notifies subscriber when a child's index was changed.
     */
    /**
     * Gets child's actual index in order of the original source.
     * @param \Avalonia\LogicalTree\ILogical $child Logical child.
     * @return int Index or -1 if child was not found.
     */
    public function GetChildIndex($child);

}
