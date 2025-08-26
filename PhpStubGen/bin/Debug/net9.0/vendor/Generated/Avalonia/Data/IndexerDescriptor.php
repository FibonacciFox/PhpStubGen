<?php
declare(strict_types=1);

namespace Avalonia\Data;

/**
 * Stub generated from .NET type Avalonia.Data.IndexerDescriptor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Holds a description of a binding for 's [] operator.
 */
class IndexerDescriptor implements \Avalonia\IDescription
{
    /**
     * @var \Avalonia\Data\BindingMode
     * Gets or sets the binding mode.
     */
    public $Mode;

    /**
     * @var \Avalonia\Data\BindingPriority
     * Gets or sets the binding priority.
     */
    public $Priority;

    /**
     * @var \Avalonia\AvaloniaProperty
     * Gets or sets the source property.
     */
    public $Property;

    /**
     * @var \Avalonia\AvaloniaObject
     * Gets or sets the source object.
     */
    public $Source;

    /**
     * @var string
     * Gets a description of the binding.
     */
    public $Description;

    /**
     * Modifies the binding mode.
     * @param \Avalonia\Data\BindingMode $mode The binding mode.
     * @return \Avalonia\Data\IndexerDescriptor The object that the method was called on.
     */
    public function WithMode($mode) {}

    /**
     * Modifies the binding priority.
     * @param \Avalonia\Data\BindingPriority $priority The binding priority.
     * @return \Avalonia\Data\IndexerDescriptor The object that the method was called on.
     */
    public function WithPriority($priority) {}

    /**
     * @return string
     */
    public function get_Description() {}

}
