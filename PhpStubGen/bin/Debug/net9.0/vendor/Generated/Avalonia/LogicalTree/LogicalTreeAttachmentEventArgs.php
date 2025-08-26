<?php
declare(strict_types=1);

namespace Avalonia\LogicalTree;

/**
 * Stub generated from .NET type Avalonia.LogicalTree.LogicalTreeAttachmentEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Holds the event arguments for the  and events.
 */
class LogicalTreeAttachmentEventArgs extends \System\EventArgs
{
    /**
     * @var \Avalonia\LogicalTree\ILogicalRoot
     * Gets the root of the logical tree that the control is being attached to or detached from.
     */
    public $Root;

    /**
     * @var \Avalonia\LogicalTree\ILogical
     * Gets the control that was attached or detached from the logical tree.
     */
    public $Source;

    /**
     * @var \Avalonia\LogicalTree\ILogical
     * Gets the control that  is being attached to or detached from.
     */
    public $Parent;

}
