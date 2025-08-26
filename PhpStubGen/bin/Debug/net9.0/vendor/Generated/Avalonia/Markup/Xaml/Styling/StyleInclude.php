<?php
declare(strict_types=1);

namespace Avalonia\Markup\Xaml\Styling;

/**
 * Stub generated from .NET type Avalonia.Markup.Xaml.Styling.StyleInclude
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Includes a style from a URL.
 */
class StyleInclude implements \Avalonia\Styling\IStyle, \Avalonia\Controls\IResourceProvider
{
    /**
     * @var \Avalonia\Controls\IResourceHost
     */
    public $Owner;

    /**
     * @var \System\Uri
     * Gets or sets the source URL.
     */
    public $Source;

    /**
     * @var \Avalonia\Styling\IStyle
     * Gets the loaded style.
     */
    public $Loaded;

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
