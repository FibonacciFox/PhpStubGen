<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.ITrayIconImpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ITrayIconImpl extends \System\IDisposable
{
    /**
     * @property \Avalonia\Controls\Platform\INativeMenuExporter $MenuExporter Gets the MenuExporter to allow native menus to be exported to the TrayIcon.
     * @property \System\Action $OnClicked Gets or Sets the Action that is called when the TrayIcon is clicked.
     */
    /**
     * Sets the icon of this tray icon.
     * @param \Avalonia\Platform\IWindowIconImpl $icon
     * @return void
     */
    public function SetIcon($icon);

    /**
     * Sets the icon of this tray icon.
     * @param string $text
     * @return void
     */
    public function SetToolTipText($text);

    /**
     * Sets if the tray icon is visible or not.
     * @param bool $visible
     * @return void
     */
    public function SetIsVisible($visible);

}
