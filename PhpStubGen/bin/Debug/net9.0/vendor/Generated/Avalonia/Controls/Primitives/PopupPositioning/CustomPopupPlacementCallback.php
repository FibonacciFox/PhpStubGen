<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives\PopupPositioning;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.PopupPositioning.CustomPopupPlacementCallback
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a method that provides custom positioning for a  control.
 */
class CustomPopupPlacementCallback extends \System\MulticastDelegate
{
    /**
     * @param \Avalonia\Controls\Primitives\PopupPositioning\CustomPopupPlacement $parameters
     * @return void
     */
    public function Invoke($parameters) {}

    /**
     * @param \Avalonia\Controls\Primitives\PopupPositioning\CustomPopupPlacement $parameters
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($parameters, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
