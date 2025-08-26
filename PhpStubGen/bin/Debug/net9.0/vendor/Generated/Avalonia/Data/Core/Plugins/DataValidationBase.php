<?php
declare(strict_types=1);

namespace Avalonia\Data\Core\Plugins;

/**
 * Stub generated from .NET type Avalonia.Data.Core.Plugins.DataValidationBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for data validators.
 */
abstract class DataValidationBase extends \Avalonia\Data\Core\Plugins\PropertyAccessorBase
{
    /**
     * @var \System\Type
     */
    public $PropertyType;

    /**
     * @var \System\Object
     */
    public $Value;

    /**
     * @param \System\Object $value
     * @param \Avalonia\Data\BindingPriority $priority
     * @return bool
     */
    public function SetValue($value, $priority) {}

}
