<?php
declare(strict_types=1);

namespace Avalonia\LogicalTree;

/**
 * Stub generated from .NET type Avalonia.LogicalTree.ILogical
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a node in the logical tree.
 */
interface ILogical
{
    /**
     * @property bool $IsAttachedToLogicalTree Gets a value indicating whether the element is attached to a rooted logical tree.
     * @property \Avalonia\LogicalTree\ILogical $LogicalParent Gets the logical parent.
     * @property \Pchp\Core\ClrEvent $AttachedToLogicalTree Raised when the control is attached to a rooted logical tree.
     * @property \Pchp\Core\ClrEvent $DetachedFromLogicalTree Raised when the control is detached from a rooted logical tree.
     */
    /**
     * Notifies the control that it is being attached to a rooted logical tree.
     * @param \Avalonia\LogicalTree\LogicalTreeAttachmentEventArgs $e The event args.
     * @return void
     */
    public function NotifyAttachedToLogicalTree($e);

    /**
     * Notifies the control that it is being detached from a rooted logical tree.
     * @param \Avalonia\LogicalTree\LogicalTreeAttachmentEventArgs $e The event args.
     * @return void
     */
    public function NotifyDetachedFromLogicalTree($e);

    /**
     * Notifies the control that a change has been made to resources that apply to it.
     * @param \Avalonia\Controls\ResourcesChangedEventArgs $e The event args.
     * @return void
     */
    public function NotifyResourcesChanged($e);

}
