<?php
declare(strict_types=1);

namespace Avalonia\LogicalTree;

/**
 * Stub generated from .NET type Avalonia.LogicalTree.ChildIndexChangedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Event args for  event.
 */
class ChildIndexChangedEventArgs extends \System\EventArgs
{
    /**
     * @var \Avalonia\LogicalTree\ChildIndexChangedAction
     * Gets the type of change action that ocurred on the list control.
     */
    public $Action;

    /**
     * @var \Avalonia\LogicalTree\ILogical
     * Gets the logical child whose index was changed or null if all children should be re-evaluated.
     */
    public $Child;

    /**
     * @var int
     * Gets the new index of  or -1 if all children should be re-evaluated.
     */
    public $Index;

    /**
     * @var \Avalonia\LogicalTree\ChildIndexChangedEventArgs
     * Gets an instance of the  with an action of .
     */
    public static $ChildIndexesReset;

    /**
     * @var \Avalonia\LogicalTree\ChildIndexChangedEventArgs
     * Gets an instance of the  with an action of .
     */
    public static $TotalCountChanged;

}
