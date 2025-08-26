<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.X11Properties
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Set of X11 specific properties and events that allow deeper customization of the application per platform.
 */
class X11Properties
{
    /**
     * @param \Avalonia\Controls\Window $obj
     * @param \Avalonia\Controls\Platform\X11NetWmWindowType $value
     * @return void
     */
    public static function SetNetWmWindowType($obj, $value) {}

    /**
     * @param \Avalonia\Controls\Window $obj
     * @return \Avalonia\Controls\Platform\X11NetWmWindowType
     */
    public static function GetNetWmWindowType($obj) {}

    /**
     * @param \Avalonia\Controls\Window $obj
     * @param string $value
     * @return void
     */
    public static function SetWmClass($obj, $value) {}

    /**
     * @param \Avalonia\Controls\Window $obj
     * @return string
     */
    public static function GetWmClass($obj) {}

}
