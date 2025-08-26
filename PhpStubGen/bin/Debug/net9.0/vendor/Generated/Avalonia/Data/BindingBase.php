<?php
declare(strict_types=1);

namespace Avalonia\Data;

/**
 * Stub generated from .NET type Avalonia.Data.BindingBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class BindingBase implements \Avalonia\Data\Core\IBinding2
{
    /**
     * @var int
     * Gets or sets the amount of time, in milliseconds, to wait before updating the binding source after the value on the target changes.
     */
    public $Delay;

    /**
     * @var \Avalonia\Data\Converters\IValueConverter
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
     * @var string
     * Gets or sets the string format.
     */
    public $StringFormat;

    /**
     * @var \Avalonia\Data\UpdateSourceTrigger
     * Gets or sets a value that determines the timing of binding source updates for and  bindings.
     */
    public $UpdateSourceTrigger;

    /**
     * @var \System\WeakReference
     */
    public $DefaultAnchor;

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
