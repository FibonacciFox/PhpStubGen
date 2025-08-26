<?php
declare(strict_types=1);

namespace Avalonia\Automation\Provider;

/**
 * Stub generated from .NET type Avalonia.Automation.Provider.IEmbeddedRootProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Exposes methods and properties to support UI Automation client access to the root of an automation tree hosted by another UI framework.
 */
interface IEmbeddedRootProvider
{
    /**
     * @property \Pchp\Core\ClrEvent $FocusChanged Raised by the automation peer when the focus changes.
     */
    /**
     * Gets the currently focused element.
     * @return \Avalonia\Automation\Peers\AutomationPeer
     */
    public function GetFocus();

    /**
     * Gets the element at the specified point, expressed in top-level coordinates.
     * @param \Avalonia\Point $p The point.
     * @return \Avalonia\Automation\Peers\AutomationPeer
     */
    public function GetPeerFromPoint($p);

}
