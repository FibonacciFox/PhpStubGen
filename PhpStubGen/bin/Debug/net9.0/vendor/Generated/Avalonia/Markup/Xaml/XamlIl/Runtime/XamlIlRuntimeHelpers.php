<?php
declare(strict_types=1);

namespace Avalonia\Markup\Xaml\XamlIl\Runtime;

/**
 * Stub generated from .NET type Avalonia.Markup.Xaml.XamlIl.Runtime.XamlIlRuntimeHelpers
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class XamlIlRuntimeHelpers
{
    /**
     * Converts a  into a .
     * @param \Avalonia\Markup\Xaml\XamlIl\Runtime\IAvaloniaXamlIlParentStackProvider $provider
     * @return \Avalonia\Markup\Xaml\XamlIl\Runtime\IAvaloniaXamlIlEagerParentStackProvider
     */
    public static function AsEagerParentStackProvider($provider) {}

    /**
     * @param \System\Object $target
     * @param \System\Object $property
     * @param \System\IServiceProvider $prov
     * @param \System\Object $value
     * @return void
     */
    public static function ApplyNonMatchingMarkupExtensionV1($target, $property, $prov, $value) {}

    /**
     * @param \System\IServiceProvider $compiled
     * @return \System\IServiceProvider
     */
    public static function CreateInnerServiceProviderV1($compiled) {}

    /**
     * @return \System\IServiceProvider
     */
    public static function CreateRootServiceProviderV2() {}

    /**
     * @param \System\IServiceProvider $parentServiceProvider
     * @return \System\IServiceProvider
     */
    public static function CreateRootServiceProviderV3($parentServiceProvider) {}

}
