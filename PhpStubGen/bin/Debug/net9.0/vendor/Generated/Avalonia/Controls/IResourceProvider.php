<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.IResourceProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an object that can be queried for resources but does not appear in the logical tree.
 */
interface IResourceProvider extends \Avalonia\Controls\IResourceNode
{
    /**
     * @property \Avalonia\Controls\IResourceHost $Owner Gets the owner of the resource provider.
     * @property \Pchp\Core\ClrEvent $OwnerChanged Raised when the  of the resource provider changes.
     */
    /**
     * Adds an owner to the resource provider.
     * @param \Avalonia\Controls\IResourceHost $owner The owner.
     * @return void
     */
    public function AddOwner($owner);

    /**
     * Removes a resource provider owner.
     * @param \Avalonia\Controls\IResourceHost $owner The owner.
     * @return void
     */
    public function RemoveOwner($owner);

}
