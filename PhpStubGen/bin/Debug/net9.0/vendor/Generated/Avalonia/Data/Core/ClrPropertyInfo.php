<?php
declare(strict_types=1);

namespace Avalonia\Data\Core;

/**
 * Stub generated from .NET type Avalonia.Data.Core.ClrPropertyInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ClrPropertyInfo implements \Avalonia\Data\Core\IPropertyInfo
{
    /**
     * @var string
     */
    public $Name;

    /**
     * @var \System\Type
     */
    public $PropertyType;

    /**
     * @var bool
     */
    public $CanSet;

    /**
     * @var bool
     */
    public $CanGet;

    /**
     * @param \System\Object $target
     * @return \System\Object
     */
    public function Get($target) {}

    /**
     * @param \System\Object $target
     * @param \System\Object $value
     * @return void
     */
    public function Set($target, $value) {}

    /**
     * @return string
     */
    public function get_Name() {}

    /**
     * @return bool
     */
    public function get_CanSet() {}

    /**
     * @return bool
     */
    public function get_CanGet() {}

    /**
     * @return \System\Type
     */
    public function get_PropertyType() {}

}
