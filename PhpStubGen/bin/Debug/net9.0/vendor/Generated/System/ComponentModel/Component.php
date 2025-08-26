<?php
declare(strict_types=1);

namespace System\ComponentModel;

/**
 * Stub generated from .NET type System.ComponentModel.Component
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Component extends \System\MarshalByRefObject implements \System\ComponentModel\IComponent
{
    /**
     * @var \System\ComponentModel\ISite
     */
    public $Site;

    /**
     * @var \System\ComponentModel\IContainer
     */
    public $Container;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Disposed->add(callable $callback);
     */
    public $Disposed;

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return \System\ComponentModel\ISite
     */
    public function get_Site() {}

    /**
     * @param \System\ComponentModel\ISite $value
     * @return void
     */
    public function set_Site($value) {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function add_Disposed($value) {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function remove_Disposed($value) {}

}
