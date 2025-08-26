<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.MenuBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for menu controls.
 */
abstract class MenuBase extends \Avalonia\Controls\Primitives\SelectingItemsControl implements \Avalonia\Input\IFocusScope, \Avalonia\Controls\IMenu
{
    /**
     * @var bool
     * Gets a value indicating whether the menu is open.
     */
    public $IsOpen;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a  is opened.
     * Use: $hook = $this->Opened->add(callable $callback);
     */
    public $Opened;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a  is closed.
     * Use: $hook = $this->Closed->add(callable $callback);
     */
    public $Closed;

    /**
     * Closes the menu.
     * @return void
     */
    public function Close() {}

    /**
     * Opens the menu.
     * @return void
     */
    public function Open() {}

    /**
     * @return \Avalonia\Controls\Platform\IMenuInteractionHandler
     */
    public function get_InteractionHandler() {}

    /**
     * @return bool
     */
    public function get_IsOpen() {}

    /**
     * @return \Avalonia\Rendering\IRenderRoot
     */
    public function get_VisualRoot() {}

}
