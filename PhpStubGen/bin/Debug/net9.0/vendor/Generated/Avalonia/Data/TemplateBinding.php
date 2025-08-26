<?php
declare(strict_types=1);

namespace Avalonia\Data;

/**
 * Stub generated from .NET type Avalonia.Data.TemplateBinding
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A XAML binding to a property on a control's templated parent.
 */
class TemplateBinding extends \Avalonia\Data\Core\UntypedBindingExpressionBase implements \Avalonia\Data\Core\IBinding2, \Avalonia\Styling\ISetterValue
{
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
     * @var \Avalonia\Data\BindingMode
     * Gets or sets the binding mode.
     */
    public $Mode;

    /**
     * @var \Avalonia\AvaloniaProperty
     * Gets or sets the name of the source property on the templated parent.
     */
    public $Property;

    /**
     * @var string
     */
    public $Description;

    /**
     * @return \Avalonia\Data\IBinding
     */
    public function ProvideValue() {}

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

    /**
     * Notifies that the object has been added as a setter value.
     * @param \Avalonia\Styling\SetterBase $setter
     * @return void
     */
    public function Initialize($setter) {}

}
