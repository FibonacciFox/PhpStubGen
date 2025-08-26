<?php
declare(strict_types=1);

namespace Avalonia\Markup\Xaml;

/**
 * Stub generated from .NET type Avalonia.Markup.Xaml.RuntimeXamlLoaderDocument
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RuntimeXamlLoaderDocument
{
    /**
     * @var \System\Uri
     * The URI of the XAML being loaded.
     */
    public $BaseUri;

    /**
     * @var \System\Object
     * The optional instance into which the XAML should be loaded.
     */
    public $RootInstance;

    /**
     * @var \System\IO\Stream
     * The stream containing the XAML.
     */
    public $XamlStream;

    /**
     * @var \System\IServiceProvider
     * Parent's service provider to pass to the Build method or type ctor, if available.
     */
    public $ServiceProvider;

}
