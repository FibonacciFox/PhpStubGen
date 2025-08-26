<?php
declare(strict_types=1);

namespace Avalonia\Automation\Peers;

/**
 * Stub generated from .NET type Avalonia.Automation.Peers.WindowBaseAutomationPeer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class WindowBaseAutomationPeer extends \Avalonia\Automation\Peers\ControlAutomationPeer implements \Avalonia\Automation\Provider\IRootProvider
{
    /**
     * @var \Avalonia\Controls\WindowBase
     */
    public $Owner;

    /**
     * @var \Avalonia\Platform\ITopLevelImpl
     */
    public $PlatformImpl;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->FocusChanged->add(callable $callback);
     */
    public $FocusChanged;

    /**
     * @return \Avalonia\Automation\Peers\AutomationPeer
     */
    public function GetFocus() {}

    /**
     * @param \Avalonia\Point $p
     * @return \Avalonia\Automation\Peers\AutomationPeer
     */
    public function GetPeerFromPoint($p) {}

    /**
     * @return \Avalonia\Platform\ITopLevelImpl
     */
    public function get_PlatformImpl() {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function add_FocusChanged($value) {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function remove_FocusChanged($value) {}

}
