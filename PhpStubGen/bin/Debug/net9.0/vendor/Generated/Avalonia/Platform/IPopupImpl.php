<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IPopupImpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a platform-specific popup window implementation.
 */
interface IPopupImpl extends \Avalonia\Platform\IWindowBaseImpl
{
    /**
     * @property \Avalonia\Controls\Primitives\PopupPositioning\IPopupPositioner $PopupPositioner
     */
    /**
     * @param bool $enabled
     * @return void
     */
    public function SetWindowManagerAddShadowHint($enabled);

    /**
     * @return void
     */
    public function TakeFocus();

}
