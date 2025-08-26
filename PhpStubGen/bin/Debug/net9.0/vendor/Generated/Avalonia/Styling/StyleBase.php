<?php
declare(strict_types=1);

namespace Avalonia\Styling;

/**
 * Stub generated from .NET type Avalonia.Styling.StyleBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for  and .
 */
abstract class StyleBase extends \Avalonia\AvaloniaObject implements \Avalonia\Styling\IStyle, \Avalonia\Controls\IResourceProvider
{
    /**
     * @var \Avalonia\Controls\IResourceHost
     */
    public $Owner;

    /**
     * @var \Avalonia\Styling\IStyle
     */
    public $Parent;

    /**
     * @var \Avalonia\Controls\IResourceDictionary
     */
    public $Resources;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->OwnerChanged->add(callable $callback);
     */
    public $OwnerChanged;

    /**
     * @method void Add(\Avalonia\Styling\IStyle $style)
     */
    /**
     * @param \Avalonia\Styling\SetterBase $setter
     * @return void
     */
    public function Add($setter) {}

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
