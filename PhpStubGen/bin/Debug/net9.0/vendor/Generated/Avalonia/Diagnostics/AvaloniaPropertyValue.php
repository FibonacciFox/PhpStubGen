<?php
declare(strict_types=1);

namespace Avalonia\Diagnostics;

/**
 * Stub generated from .NET type Avalonia.Diagnostics.AvaloniaPropertyValue
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Holds diagnostic-related information about the value of an on an .
 */
class AvaloniaPropertyValue
{
    /**
     * @var \Avalonia\AvaloniaProperty
     * Gets the property.
     */
    public $Property;

    /**
     * @var \System\Object
     * Gets the current property value.
     */
    public $Value;

    /**
     * @var \Avalonia\Data\BindingPriority
     * Gets the priority of the current value.
     */
    public $Priority;

    /**
     * @var string
     * Gets a diagnostic string.
     */
    public $Diagnostic;

    /**
     * @var bool
     * Gets a value indicating whether the  was overridden by a call to .
     */
    public $IsOverriddenCurrentValue;

}
