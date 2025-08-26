<?php
declare(strict_types=1);

namespace Avalonia\Markup\Xaml;

/**
 * Stub generated from .NET type Avalonia.Markup.Xaml.RuntimeXamlLoaderConfiguration.XamlDiagnosticFunc
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Delegate for  property.
 */
class XamlDiagnosticFunc extends \System\MulticastDelegate
{
    /**
     * @param \Avalonia\Markup\Xaml\RuntimeXamlDiagnostic $diagnostic
     * @return \Avalonia\Markup\Xaml\RuntimeXamlDiagnosticSeverity
     */
    public function Invoke($diagnostic) {}

    /**
     * @param \Avalonia\Markup\Xaml\RuntimeXamlDiagnostic $diagnostic
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($diagnostic, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return \Avalonia\Markup\Xaml\RuntimeXamlDiagnosticSeverity
     */
    public function EndInvoke($result) {}

}
