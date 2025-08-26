<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.PropertyCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Manages list of properties, organized by a key.
 */
class PropertyCollection extends \System\ValueType implements \Devsense\PHP\Syntax\IPropertyCollection
{
    /**
     * @var int
     * Gets amount of properties in the container.
     */
    public $Count;

    /**
     * Sets property into the container.
     * @param \System\Object $key Key.
     * @param \System\Object $value Value.
     * @return void
     */
    public function SetProperty($key, $value) {}

    /**
     * Tries to get property from the container.
     * @param \System\Object $key Key.
     * @return \System\Object null or property value.
     */
    public function GetProperty($key) {}

    /**
     * Removes property from the container.
     * @param \System\Object $key Key.
     * @return bool True if property was found and removed. otherwise false.
     */
    public function RemoveProperty($key) {}

    /**
     * Clears the container.
     * @return void
     */
    public function ClearProperties() {}

    /**
     * @param \System\Object $key
     * @return \System\Object
     */
    public function get_Item($key) {}

    /**
     * @param \System\Object $key
     * @param \System\Object $value
     * @return void
     */
    public function set_Item($key, $value) {}

}
