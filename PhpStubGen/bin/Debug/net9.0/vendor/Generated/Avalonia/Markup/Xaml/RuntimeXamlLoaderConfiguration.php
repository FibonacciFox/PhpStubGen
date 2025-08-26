<?php
declare(strict_types=1);

namespace Avalonia\Markup\Xaml;

/**
 * Stub generated from .NET type Avalonia.Markup.Xaml.RuntimeXamlLoaderConfiguration
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RuntimeXamlLoaderConfiguration
{
    /**
     * @var \System\Reflection\Assembly
     * Default assembly for clr-namespace:.
     */
    public $LocalAssembly;

    /**
     * @var bool
     * Defines is CompiledBinding should be used by default. Default is 'false'.
     */
    public $UseCompiledBindingsByDefault;

    /**
     * @var bool
     * Indicates whether the XAML is being loaded in design mode. Default is 'false'.
     */
    public $DesignMode;

    /**
     * @var \Avalonia\Markup\Xaml\RuntimeXamlLoaderConfiguration\XamlDiagnosticFunc
     * XAML diagnostics handler.
     */
    public $DiagnosticHandler;

}
