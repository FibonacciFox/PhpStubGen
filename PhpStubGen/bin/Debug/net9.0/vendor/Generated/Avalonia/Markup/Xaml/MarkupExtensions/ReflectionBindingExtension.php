<?php
declare(strict_types=1);

namespace Avalonia\Markup\Xaml\MarkupExtensions;

/**
 * Stub generated from .NET type Avalonia.Markup.Xaml.MarkupExtensions.ReflectionBindingExtension
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ReflectionBindingExtension
{
    /**
     * @var int
     */
    public $Delay;

    /**
     * @var \Avalonia\Data\Converters\IValueConverter
     */
    public $Converter;

    /**
     * @var \System\Globalization\CultureInfo
     */
    public $ConverterCulture;

    /**
     * @var \System\Object
     */
    public $ConverterParameter;

    /**
     * @var string
     */
    public $ElementName;

    /**
     * @var \System\Object
     */
    public $FallbackValue;

    /**
     * @var \Avalonia\Data\BindingMode
     */
    public $Mode;

    /**
     * @var string
     */
    public $Path;

    /**
     * @var \Avalonia\Data\BindingPriority
     */
    public $Priority;

    /**
     * @var \System\Object
     */
    public $Source;

    /**
     * @var string
     */
    public $StringFormat;

    /**
     * @var \Avalonia\Data\RelativeSource
     */
    public $RelativeSource;

    /**
     * @var \System\Object
     */
    public $TargetNullValue;

    /**
     * @var \Avalonia\Data\UpdateSourceTrigger
     * Gets or sets a value that determines the timing of binding source updates for and  bindings.
     */
    public $UpdateSourceTrigger;

    /**
     * @param \System\IServiceProvider $serviceProvider
     * @return \Avalonia\Data\Binding
     */
    public function ProvideValue($serviceProvider) {}

}
