<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.PropertyCollectionClass
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Helper reference object implementing
 */
class PropertyCollectionClass implements \Devsense\PHP\Syntax\IPropertyCollection
{
    /**
     * @var int
     * Gets amount of properties in the container.
     */
    public $Count;

    /**
     * @return void
     */
    public function ClearProperties() {}

    /**
     * @param \System\Object $key
     * @return \System\Object
     */
    public function GetProperty($key) {}

    /**
     * @param \System\Object $key
     * @return bool
     */
    public function RemoveProperty($key) {}

    /**
     * @param \System\Object $key
     * @param \System\Object $value
     * @return void
     */
    public function SetProperty($key, $value) {}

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
