<?php
declare(strict_types=1);

namespace Avalonia\Automation\Peers;

/**
 * Stub generated from .NET type Avalonia.Automation.Peers.ToggleButtonAutomationPeer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ToggleButtonAutomationPeer extends \Avalonia\Automation\Peers\ContentControlAutomationPeer implements \Avalonia\Automation\Provider\IToggleProvider
{
    /**
     * @var \Avalonia\Controls\Primitives\ToggleButton
     */
    public $Owner;

    /**
     * @return \Avalonia\Automation\Provider\ToggleState
     */
    public function get_ToggleState() {}

    /**
     * Cycles through the toggle states of a control.
     * @return void
     */
    public function Toggle() {}

}
