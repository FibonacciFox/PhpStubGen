<?php
declare(strict_types=1);

namespace Avalonia\Controls\ApplicationLifetimes;

/**
 * Stub generated from .NET type Avalonia.Controls.ApplicationLifetimes.ClassicDesktopStyleApplicationLifetime
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ClassicDesktopStyleApplicationLifetime implements \Avalonia\Controls\ApplicationLifetimes\IClassicDesktopStyleApplicationLifetime, \System\IDisposable
{
    /**
     * @var array
     * Gets the arguments passed to the AppBuilder Start method.
     */
    public $Args;

    /**
     * @var \Avalonia\Controls\ShutdownMode
     */
    public $ShutdownMode;

    /**
     * @var \Avalonia\Controls\Window
     */
    public $MainWindow;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Startup->add(callable $callback);
     */
    public $Startup;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->ShutdownRequested->add(callable $callback);
     */
    public $ShutdownRequested;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Exit->add(callable $callback);
     */
    public $Exit;

    /**
     * @method int Start(array $args)
     */
    /**
     * @param int $exitCode
     * @return void
     */
    public function Shutdown($exitCode = null) {}

    /**
     * @param int $exitCode
     * @return bool
     */
    public function TryShutdown($exitCode = null) {}

    /**
     * Since the lifetime must be set up/prepared with 'args' before executing Start(), an overload with no parameters seems more suitable for integrating with some lifetime manager providers, such as MS HostApplicationBuilder.
     * @return int exit code
     */
    public function Start() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return array
     */
    public function get_Args() {}

    /**
     * @return \Avalonia\Controls\ShutdownMode
     */
    public function get_ShutdownMode() {}

    /**
     * @param \Avalonia\Controls\ShutdownMode $value
     * @return void
     */
    public function set_ShutdownMode($value) {}

    /**
     * @return \Avalonia\Controls\Window
     */
    public function get_MainWindow() {}

    /**
     * @param \Avalonia\Controls\Window $value
     * @return void
     */
    public function set_MainWindow($value) {}

}
