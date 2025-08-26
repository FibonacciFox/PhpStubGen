<?php
declare(strict_types=1);

namespace Avalonia\Markup\Xaml\MarkupExtensions;

/**
 * Stub generated from .NET type Avalonia.Markup.Xaml.MarkupExtensions.RelativeSourceExtension
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RelativeSourceExtension
{
    /**
     * @var \Avalonia\Data\RelativeSourceMode
     */
    public $Mode;

    /**
     * @var \System\Type
     */
    public $AncestorType;

    /**
     * @var \Avalonia\Data\TreeType
     */
    public $Tree;

    /**
     * @var int
     */
    public $AncestorLevel;

    /**
     * @param \System\IServiceProvider $serviceProvider
     * @return \Avalonia\Data\RelativeSource
     */
    public function ProvideValue($serviceProvider) {}

}
