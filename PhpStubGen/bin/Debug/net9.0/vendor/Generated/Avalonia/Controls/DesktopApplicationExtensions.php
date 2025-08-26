<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.DesktopApplicationExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DesktopApplicationExtensions
{
    /**
     * @method void Run(\Avalonia\Application $app, \Avalonia\Controls\Window $mainWindow)
     * @method void Run(\Avalonia\Application $app, \System\Threading\CancellationToken $token)
     */
    /**
     * On desktop-style platforms runs the application's main loop until closable is closed
     * @param \Avalonia\Application $app
     * @param \Avalonia\Input\ICloseable $closable
     * @return void
     */
    public static function Run($app, $closable) {}

}
