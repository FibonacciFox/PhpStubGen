<?php
declare(strict_types=1);

namespace Avalonia\Automation\Peers;

/**
 * Stub generated from .NET type Avalonia.Automation.Peers.ControlAutomationPeer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An automation peer which represents a  element.
 */
class ControlAutomationPeer extends \Avalonia\Automation\Peers\AutomationPeer
{
    /**
     * @var \Avalonia\Controls\Control
     */
    public $Owner;

    /**
     * @param \Avalonia\Controls\Control $element
     * @return \Avalonia\Automation\Peers\AutomationPeer
     */
    public function GetOrCreate($element) {}

    /**
     * Gets the  for a , creating it if necessary.
     * @param \Avalonia\Controls\Control $element The control.
     * @return \Avalonia\Automation\Peers\AutomationPeer The automation peer.
     */
    public static function CreatePeerForElement($element) {}

    /**
     * Gets an existing  for a .
     * @param \Avalonia\Controls\Control $element The control.
     * @return \Avalonia\Automation\Peers\AutomationPeer The automation peer if already created; otherwise null.
     */
    public static function FromElement($element) {}

}
