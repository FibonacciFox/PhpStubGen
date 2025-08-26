<?php
declare(strict_types=1);

namespace Avalonia\Styling;

/**
 * Stub generated from .NET type Avalonia.Styling.Styles
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A style that consists of a number of child styles.
 */
class Styles extends \Avalonia\AvaloniaObject implements \Avalonia\Styling\IStyle, \Avalonia\Controls\IResourceProvider
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @var \Avalonia\Controls\IResourceHost
     */
    public $Owner;

    /**
     * @var \Avalonia\Controls\IResourceDictionary
     * Gets or sets a dictionary of style resources.
     */
    public $Resources;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->CollectionChanged->add(callable $callback);
     */
    public $CollectionChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->OwnerChanged->add(callable $callback);
     */
    public $OwnerChanged;

    /**
     * @param int $oldIndex
     * @param int $newIndex
     * @return void
     */
    public function Move($oldIndex, $newIndex) {}

    /**
     * @param int $oldIndex
     * @param int $count
     * @param int $newIndex
     * @return void
     */
    public function MoveRange($oldIndex, $count, $newIndex) {}

    /**
     * @param int $index
     * @param int $count
     * @return void
     */
    public function RemoveRange($index, $count) {}

    /**
     * @param \Avalonia\Styling\IStyle $item
     * @return int
     */
    public function IndexOf($item) {}

    /**
     * @param int $index
     * @param \Avalonia\Styling\IStyle $item
     * @return void
     */
    public function Insert($index, $item) {}

    /**
     * @param int $index
     * @return void
     */
    public function RemoveAt($index) {}

    /**
     * @param \Avalonia\Styling\IStyle $item
     * @return void
     */
    public function Add($item) {}

    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @param \Avalonia\Styling\IStyle $item
     * @return bool
     */
    public function Contains($item) {}

    /**
     * @param array $array
     * @param int $arrayIndex
     * @return void
     */
    public function CopyTo($array, $arrayIndex) {}

    /**
     * @param \Avalonia\Styling\IStyle $item
     * @return bool
     */
    public function Remove($item) {}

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
