<?php
declare(strict_types=1);

namespace Avalonia\Data;

/**
 * Stub generated from .NET type Avalonia.Data.InstancedBinding
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Holds the result of calling .
 */
class InstancedBinding
{
    /**
     * @var \Avalonia\Data\BindingMode
     * Gets the binding mode with which the binding was initiated.
     */
    public $Mode;

    /**
     * @var \Avalonia\Data\BindingPriority
     * Gets the binding priority.
     */
    public $Priority;

    /**
     * Creates a new one-time binding with a fixed value.
     * @param \System\Object $value The value.
     * @param \Avalonia\Data\BindingPriority $priority The priority of the binding.
     * @return \Avalonia\Data\InstancedBinding An  instance.
     */
    public static function OneTime($value, $priority = null) {}

    /**
     * Creates a copy of the  with a different priority.
     * @param \Avalonia\Data\BindingPriority $priority The priority of the binding.
     * @return \Avalonia\Data\InstancedBinding An  instance.
     */
    public function WithPriority($priority) {}

}
