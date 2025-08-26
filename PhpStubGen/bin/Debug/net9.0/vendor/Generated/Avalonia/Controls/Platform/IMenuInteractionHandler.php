<?php
declare(strict_types=1);

namespace Avalonia\Controls\Platform;

/**
 * Stub generated from .NET type Avalonia.Controls.Platform.IMenuInteractionHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Handles user interaction for menus.
 */
interface IMenuInteractionHandler
{
    /**
     * Attaches the interaction handler to a menu.
     * @param \Avalonia\Controls\MenuBase $menu The menu.
     * @return void
     */
    public function Attach($menu);

    /**
     * Detaches the interaction handler from the attached menu.
     * @param \Avalonia\Controls\MenuBase $menu
     * @return void
     */
    public function Detach($menu);

}
