<?php
declare(strict_types=1);

namespace Avalonia\Controls\Automation\Peers;

/**
 * Stub generated from .NET type Avalonia.Controls.Automation.Peers.EmbeddableControlRootAutomationPeer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class EmbeddableControlRootAutomationPeer extends \Avalonia\Automation\Peers\ContentControlAutomationPeer implements \Avalonia\Automation\Provider\IEmbeddedRootProvider
{
    /**
     * @var \Avalonia\Controls\Embedding\EmbeddableControlRoot
     */
    public $Owner;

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
