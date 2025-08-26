<?php
declare(strict_types=1);

namespace Avalonia\Data;

/**
 * Stub generated from .NET type Avalonia.Data.MultiBinding
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A XAML binding that calculates an aggregate value from multiple child .
 */
class MultiBinding implements \Avalonia\Data\Core\IBinding2
{
    /**
     * @var \Avalonia\Data\Converters\IMultiValueConverter
     * Gets or sets the  to use.
     */
    public $Converter;

    /**
     * @var \System\Globalization\CultureInfo
     * Gets or sets the culture in which to evaluate the converter.
     */
    public $ConverterCulture;

    /**
     * @var \System\Object
     * Gets or sets a parameter to pass to .
     */
    public $ConverterParameter;

    /**
     * @var \System\Object
     * Gets or sets the value to use when the binding is unable to produce a value.
     */
    public $FallbackValue;

    /**
     * @var \System\Object
     * Gets or sets the value to use when the binding result is null.
     */
    public $TargetNullValue;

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
     * @var \Avalonia\Data\RelativeSource
     * Gets or sets the relative source for the binding.
     */
    public $RelativeSource;

    /**
     * @var string
     * Gets or sets the string format.
     */
    public $StringFormat;

    /**
     * @param \Avalonia\AvaloniaObject $target
     * @param \Avalonia\AvaloniaProperty $targetProperty
     * @param \System\Object $anchor
     * @param bool $enableDataValidation
     * @return \Avalonia\Data\InstancedBinding
     */
    public function Initiate($target, $targetProperty, $anchor = null, $enableDataValidation = null) {}

    /**
     * @param \Avalonia\AvaloniaObject $target
     * @param \Avalonia\AvaloniaProperty $targetProperty
     * @param \System\Object $anchor
     * @return \Avalonia\Data\BindingExpressionBase
     */
    public function Instance($target, $targetProperty, $anchor) {}

}
