<?php
declare(strict_types=1);

namespace Microsoft\Win32;

/**
 * Stub generated from .NET type Microsoft.Win32.SystemEvents
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides access to system event notifications. This class cannot be inherited.
 */
class SystemEvents
{
    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the user changes the display settings.
     * Use: $hook = $this->DisplaySettingsChanged->add(callable $callback);
     */
    public static $DisplaySettingsChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the display settings are changing.
     * Use: $hook = $this->DisplaySettingsChanging->add(callable $callback);
     */
    public static $DisplaySettingsChanging;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs before the thread that listens for system events is terminated.
     * Use: $hook = $this->EventsThreadShutdown->add(callable $callback);
     */
    public static $EventsThreadShutdown;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the user adds fonts to or removes fonts from the system.
     * Use: $hook = $this->InstalledFontsChanged->add(callable $callback);
     */
    public static $InstalledFontsChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the system is running out of available RAM.
     * Use: $hook = $this->LowMemory->add(callable $callback);
     */
    public static $LowMemory;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the user switches to an application that uses a different palette.
     * Use: $hook = $this->PaletteChanged->add(callable $callback);
     */
    public static $PaletteChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the user suspends or resumes the system.
     * Use: $hook = $this->PowerModeChanged->add(callable $callback);
     */
    public static $PowerModeChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the user is logging off or shutting down the system.
     * Use: $hook = $this->SessionEnded->add(callable $callback);
     */
    public static $SessionEnded;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the user is trying to log off or shut down the system.
     * Use: $hook = $this->SessionEnding->add(callable $callback);
     */
    public static $SessionEnding;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the currently logged-in user has changed.
     * Use: $hook = $this->SessionSwitch->add(callable $callback);
     */
    public static $SessionSwitch;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the user changes the time on the system clock.
     * Use: $hook = $this->TimeChanged->add(callable $callback);
     */
    public static $TimeChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a windows timer interval has expired.
     * Use: $hook = $this->TimerElapsed->add(callable $callback);
     */
    public static $TimerElapsed;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a user preference has changed.
     * Use: $hook = $this->UserPreferenceChanged->add(callable $callback);
     */
    public static $UserPreferenceChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a user preference is changing.
     * Use: $hook = $this->UserPreferenceChanging->add(callable $callback);
     */
    public static $UserPreferenceChanging;

    /**
     * Creates a new window timer associated with the system events window.
     * @param int $interval Specifies the interval between timer notifications, in milliseconds.
     * @return \System\IntPtr The ID of the new timer.
     */
    public static function CreateTimer($interval) {}

    /**
     * Invokes the specified delegate using the thread that listens for system events.
     * @param \System\Delegate $method A delegate to invoke using the thread that listens for system events.
     * @return void
     */
    public static function InvokeOnEventsThread($method) {}

    /**
     * Terminates the timer specified by the given id.
     * @param \System\IntPtr $timerId The ID of the timer to terminate.
     * @return void
     */
    public static function KillTimer($timerId) {}

}
