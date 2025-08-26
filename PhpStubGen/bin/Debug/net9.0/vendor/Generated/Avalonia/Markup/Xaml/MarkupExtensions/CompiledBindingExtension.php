<?php
declare(strict_types=1);

namespace Avalonia\Markup\Xaml\MarkupExtensions;

/**
 * Stub generated from .NET type Avalonia.Markup.Xaml.MarkupExtensions.CompiledBindingExtension
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class CompiledBindingExtension extends \Avalonia\Data\BindingBase
{
    /**
     * @var \Avalonia\Markup\Xaml\MarkupExtensions\CompiledBindings\CompiledBindingPath
     */
    public $Path;

    /**
     * @var \System\Object
     */
    public $Source;

    /**
     * @var \System\Type
     */
    public $DataType;

    /**
     * @param \System\IServiceProvider $provider
     * @return \Avalonia\Markup\Xaml\MarkupExtensions\CompiledBindingExtension
     */
    public function ProvideValue($provider) {}

    /**
     * @param \Avalonia\AvaloniaObject $target
     * @param \Avalonia\AvaloniaProperty $targetProperty
     * @param \System\Object $anchor
     * @param bool $enableDataValidation
     * @return \Avalonia\Data\InstancedBinding
     */
    public function Initiate($target, $targetProperty, $anchor = null, $enableDataValidation = null) {}

}
