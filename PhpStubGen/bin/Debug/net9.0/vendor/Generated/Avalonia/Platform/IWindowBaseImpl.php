<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IWindowBaseImpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IWindowBaseImpl extends \Avalonia\Platform\ITopLevelImpl
{
    /**
     * @property \Avalonia\PixelPoint $Position Gets the position of the window in device pixels.
     * @property \System\Action $Deactivated Gets or sets a method called when the window is deactivated (loses focus).
     * @property \System\Action $Activated Gets or sets a method called when the window is activated (receives focus).
     * @property \Avalonia\Size $MaxAutoSizeHint Gets a maximum client size hint for an auto-sizing window, in device-independent pixels.
     */
    /**
     * Shows the window.
     * @param bool $activate Whether to activate the shown window.
     * @param bool $isDialog Whether the window is being shown as a dialog.
     * @return void
     */
    public function Show($activate, $isDialog);

    /**
     * Hides the window.
     * @return void
     */
    public function Hide();

    /**
     * Activates the window.
     * @return void
     */
    public function Activate();

    /**
     * Sets whether this window appears on top of all other windows
     * @param bool $value
     * @return void
     */
    public function SetTopmost($value);

}
