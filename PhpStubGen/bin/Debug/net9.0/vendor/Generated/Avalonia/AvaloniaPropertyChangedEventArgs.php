<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.AvaloniaPropertyChangedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides information for a avalonia property change.
 */
abstract class AvaloniaPropertyChangedEventArgs extends \System\EventArgs
{
    /**
     * @var \Avalonia\AvaloniaObject
     * Gets the  that the property changed on.
     */
    public $Sender;

    /**
     * @var \Avalonia\AvaloniaProperty
     * Gets the property that changed.
     */
    public $Property;

    /**
     * @var \System\Object
     * Gets the old value of the property.
     */
    public $OldValue;

    /**
     * @var \System\Object
     * Gets the new value of the property.
     */
    public $NewValue;

    /**
     * @var \Avalonia\Data\BindingPriority
     * Gets the priority of the binding that produced the value.
     */
    public $Priority;

}
