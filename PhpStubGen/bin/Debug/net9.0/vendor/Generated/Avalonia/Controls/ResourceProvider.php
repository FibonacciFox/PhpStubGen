<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.ResourceProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base implementation for IResourceProvider interface. Includes Owner property management.
 */
abstract class ResourceProvider extends \Avalonia\AvaloniaObject implements \Avalonia\Controls\IResourceProvider
{
    /**
     * @var bool
     */
    public $HasResources;

    /**
     * @var \Avalonia\Controls\IResourceHost
     */
    public $Owner;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->OwnerChanged->add(callable $callback);
     */
    public $OwnerChanged;

    /**
     * @return \Avalonia\Controls\IResourceHost
     */
    public function get_Owner() {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function add_OwnerChanged($value) {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function remove_OwnerChanged($value) {}

    /**
     * Adds an owner to the resource provider.
     * @param \Avalonia\Controls\IResourceHost $owner The owner.
     * @return void
     */
    public function AddOwner($owner) {}

    /**
     * Removes a resource provider owner.
     * @param \Avalonia\Controls\IResourceHost $owner The owner.
     * @return void
     */
    public function RemoveOwner($owner) {}

}
