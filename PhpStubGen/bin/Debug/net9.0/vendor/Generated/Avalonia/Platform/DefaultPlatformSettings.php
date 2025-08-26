<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.DefaultPlatformSettings
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A default implementation of  for platforms.
 */
class DefaultPlatformSettings implements \Avalonia\Platform\IPlatformSettings
{
    /**
     * @var \System\TimeSpan
     */
    public $HoldWaitDuration;

    /**
     * @var \Avalonia\Input\Platform\PlatformHotkeyConfiguration
     */
    public $HotkeyConfiguration;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->ColorValuesChanged->add(callable $callback);
     */
    public $ColorValuesChanged;

    /**
     * @param \Avalonia\Input\PointerType $type
     * @return \Avalonia\Size
     */
    public function GetTapSize($type) {}

    /**
     * @param \Avalonia\Input\PointerType $type
     * @return \Avalonia\Size
     */
    public function GetDoubleTapSize($type) {}

    /**
     * @param \Avalonia\Input\PointerType $type
     * @return \System\TimeSpan
     */
    public function GetDoubleTapTime($type) {}

    /**
     * @return \Avalonia\Platform\PlatformColorValues
     */
    public function GetColorValues() {}

    /**
     * @return \System\TimeSpan
     */
    public function get_HoldWaitDuration() {}

    /**
     * @return \Avalonia\Input\Platform\PlatformHotkeyConfiguration
     */
    public function get_HotkeyConfiguration() {}

}
