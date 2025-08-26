<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IPlatformSettings
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  interface represents a contract for accessing platform-specific settings and information. Some of these settings might be changed by used globally in the OS in runtime.
 */
interface IPlatformSettings
{
    /**
     * @property \System\TimeSpan $HoldWaitDuration Holding duration between pointer press and when event is fired.
     * @property \Avalonia\Input\Platform\PlatformHotkeyConfiguration $HotkeyConfiguration Get a configuration for platform-specific hotkeys in an Avalonia application.
     * @property \Pchp\Core\ClrEvent $ColorValuesChanged Raises when current system color values are changed. Including changing of a dark mode and accent colors.
     */
    /**
     * The size of the rectangle around the location of a pointer down that a pointer up must occur within in order to register a tap gesture, in device-independent pixels.
     * @param \Avalonia\Input\PointerType $type The pointer type.
     * @return \Avalonia\Size
     */
    public function GetTapSize($type);

    /**
     * The size of the rectangle around the location of a pointer down that a pointer up must occur within in order to register a double-tap gesture, in device-independent pixels.
     * @param \Avalonia\Input\PointerType $type The pointer type.
     * @return \Avalonia\Size
     */
    public function GetDoubleTapSize($type);

    /**
     * Gets the maximum time that may occur between the first and second click of a double- tap gesture.
     * @param \Avalonia\Input\PointerType $type
     * @return \System\TimeSpan
     */
    public function GetDoubleTapTime($type);

    /**
     * Gets current system color values including dark mode and accent colors.
     * @return \Avalonia\Platform\PlatformColorValues
     */
    public function GetColorValues();

}
