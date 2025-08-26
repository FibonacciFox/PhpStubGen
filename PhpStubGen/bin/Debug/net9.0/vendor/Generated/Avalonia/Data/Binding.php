<?php
declare(strict_types=1);

namespace Avalonia\Data;

/**
 * Stub generated from .NET type Avalonia.Data.Binding
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A XAML binding.
 */
class Binding extends \Avalonia\Data\BindingBase
{
    /**
     * @var string
     * Gets or sets the name of the element to use as the binding source.
     */
    public $ElementName;

    /**
     * @var \Avalonia\Data\RelativeSource
     * Gets or sets the relative source for the binding.
     */
    public $RelativeSource;

    /**
     * @var \System\Object
     * Gets or sets the source for the binding.
     */
    public $Source;

    /**
     * @var string
     * Gets or sets the binding path.
     */
    public $Path;

    /**
     * @param \Avalonia\AvaloniaObject $target
     * @param \Avalonia\AvaloniaProperty $targetProperty
     * @param \System\Object $anchor
     * @param bool $enableDataValidation
     * @return \Avalonia\Data\InstancedBinding
     */
    public function Initiate($target, $targetProperty, $anchor = null, $enableDataValidation = null) {}

}
