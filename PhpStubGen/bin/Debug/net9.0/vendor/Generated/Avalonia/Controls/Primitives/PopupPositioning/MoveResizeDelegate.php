<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives\PopupPositioning;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.PopupPositioning.ManagedPopupPositionerPopupImplHelper.MoveResizeDelegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MoveResizeDelegate extends \System\MulticastDelegate
{
    /**
     * @param \Avalonia\PixelPoint $position
     * @param \Avalonia\Size $size
     * @param float $scaling
     * @return void
     */
    public function Invoke($position, $size, $scaling) {}

    /**
     * @param \Avalonia\PixelPoint $position
     * @param \Avalonia\Size $size
     * @param float $scaling
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($position, $size, $scaling, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
