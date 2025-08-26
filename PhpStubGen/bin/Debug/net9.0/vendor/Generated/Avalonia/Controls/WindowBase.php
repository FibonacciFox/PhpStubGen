<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.WindowBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for top-level windows.
 */
class WindowBase extends \Avalonia\Controls\TopLevel
{
    /**
     * @var \Avalonia\Platform\IWindowBaseImpl
     */
    public $PlatformImpl;

    /**
     * @var bool
     * Gets a value that indicates whether the window is active.
     */
    public $IsActive;

    /**
     * @var \Avalonia\Controls\Screens
     */
    public $Screens;

    /**
     * @var \Avalonia\Controls\WindowBase
     * Gets or sets the owner of the window.
     */
    public $Owner;

    /**
     * @var bool
     * Gets or sets whether this window appears on top of all other windows
     */
    public $Topmost;

    /**
     * @var float
     * Gets the scaling factor for Window positioning and sizing.
     */
    public $DesktopScaling;

    /**
     * @var \Pchp\Core\ClrEvent
     * Fired when the window is activated.
     * Use: $hook = $this->Activated->add(callable $callback);
     */
    public $Activated;

    /**
     * @var \Pchp\Core\ClrEvent
     * Fired when the window is deactivated.
     * Use: $hook = $this->Deactivated->add(callable $callback);
     */
    public $Deactivated;

    /**
     * @var \Pchp\Core\ClrEvent
     * Fired when the window position is changed.
     * Use: $hook = $this->PositionChanged->add(callable $callback);
     */
    public $PositionChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the window is resized.
     * Use: $hook = $this->Resized->add(callable $callback);
     */
    public $Resized;

    /**
     * Activates the window.
     * @return void
     */
    public function Activate() {}

    /**
     * Hides the popup.
     * @return void
     */
    public function Hide() {}

    /**
     * Shows the window.
     * @return void
     */
    public function Show() {}

}
