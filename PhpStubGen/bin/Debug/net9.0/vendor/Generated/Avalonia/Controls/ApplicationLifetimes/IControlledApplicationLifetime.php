<?php
declare(strict_types=1);

namespace Avalonia\Controls\ApplicationLifetimes;

/**
 * Stub generated from .NET type Avalonia.Controls.ApplicationLifetimes.IControlledApplicationLifetime
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IControlledApplicationLifetime extends \Avalonia\Controls\ApplicationLifetimes\IApplicationLifetime
{
    /**
     * @property \Pchp\Core\ClrEvent $Startup Sent when the application is starting up.
     * @property \Pchp\Core\ClrEvent $Exit Sent when the application is exiting.
     */
    /**
     * Shuts down the application and sets the exit code that is returned to the operating system when the application exits.
     * @param int $exitCode An integer exit code for an application. The default exit code is 0.
     * @return void
     */
    public function Shutdown($exitCode = null);

}
