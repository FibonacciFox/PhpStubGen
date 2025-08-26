<?php
declare(strict_types=1);

namespace Avalonia\Controls\ApplicationLifetimes;

/**
 * Stub generated from .NET type Avalonia.Controls.ApplicationLifetimes.IClassicDesktopStyleApplicationLifetime
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Controls application lifetime in classic desktop style
 */
interface IClassicDesktopStyleApplicationLifetime extends \Avalonia\Controls\ApplicationLifetimes\IControlledApplicationLifetime
{
    /**
     * @property array $Args Gets the arguments passed to the  method.
     * @property \Avalonia\Controls\ShutdownMode $ShutdownMode Gets or sets the . This property indicates whether the application is shutdown explicitly or implicitly. If  is set to OnExplicitShutdown the application is only closes if Shutdown is called. The default is OnLastWindowClose
     * @property \Avalonia\Controls\Window $MainWindow Gets or sets the main window of the application.
     * @property \Pchp\Core\ClrEvent $ShutdownRequested Raised by the platform when an application shutdown is requested.
     */
    /**
     * Tries to Shutdown the application.  event can be used to cancel the shutdown.
     * @param int $exitCode An integer exit code for an application. The default exit code is 0.
     * @return bool
     */
    public function TryShutdown($exitCode = null);

}
