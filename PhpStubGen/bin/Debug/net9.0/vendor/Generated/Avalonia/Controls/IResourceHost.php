<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.IResourceHost
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an element which hosts resources.
 */
interface IResourceHost extends \Avalonia\Controls\IResourceNode
{
    /**
     * @property \Pchp\Core\ClrEvent $ResourcesChanged Raised when the resources change on the element or an ancestor of the element.
     */
    /**
     * Notifies the resource host that one or more of its hosted resources has changed.
     * @param \Avalonia\Controls\ResourcesChangedEventArgs $e The event args.
     * @return void
     */
    public function NotifyHostedResourcesChanged($e);

}
