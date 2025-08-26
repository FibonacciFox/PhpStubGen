<?php
declare(strict_types=1);

namespace Avalonia\Data\Core;

/**
 * Stub generated from .NET type Avalonia.Data.Core.IPropertyInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IPropertyInfo
{
    /**
     * @property string $Name
     * @property bool $CanSet
     * @property bool $CanGet
     * @property \System\Type $PropertyType
     */
    /**
     * @param \System\Object $target
     * @return \System\Object
     */
    public function Get($target);

    /**
     * @param \System\Object $target
     * @param \System\Object $value
     * @return void
     */
    public function Set($target, $value);

}
