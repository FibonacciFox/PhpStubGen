<?php
declare(strict_types=1);

namespace Avalonia\Controls\Platform;

/**
 * Stub generated from .NET type Avalonia.Controls.Platform.DefaultMenuInteractionHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides the default keyboard and pointer interaction for menus.
 */
class DefaultMenuInteractionHandler implements \Avalonia\Controls\Platform\IMenuInteractionHandler
{
    /**
     * @var \System\TimeSpan
     */
    public static $MenuShowDelay;

    /**
     * @param \Avalonia\Controls\MenuBase $menu
     * @return void
     */
    public function Attach($menu) {}

    /**
     * @param \Avalonia\Controls\MenuBase $menu
     * @return void
     */
    public function Detach($menu) {}

}
