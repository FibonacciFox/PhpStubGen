<?php
declare(strict_types=1);

namespace Avalonia\Automation\Peers;

/**
 * Stub generated from .NET type Avalonia.Automation.Peers.ComboBoxAutomationPeer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ComboBoxAutomationPeer extends \Avalonia\Automation\Peers\SelectingItemsControlAutomationPeer implements \Avalonia\Automation\Provider\IExpandCollapseProvider, \Avalonia\Automation\Provider\IValueProvider
{
    /**
     * @var \Avalonia\Controls\ComboBox
     */
    public $Owner;

    /**
     * @var \Avalonia\Automation\ExpandCollapseState
     */
    public $ExpandCollapseState;

    /**
     * @var bool
     */
    public $ShowsMenu;

    /**
     * @return void
     */
    public function Collapse() {}

    /**
     * @return void
     */
    public function Expand() {}

    /**
     * @return \Avalonia\Automation\ExpandCollapseState
     */
    public function get_ExpandCollapseState() {}

    /**
     * @return bool
     */
    public function get_ShowsMenu() {}

    /**
     * @return bool
     */
    public function get_IsReadOnly() {}

    /**
     * @return string
     */
    public function get_Value() {}

    /**
     * Sets the value of a control.
     * @param string $value The value to set. The provider is responsible for converting the value to the appropriate data type.
     * @return void
     */
    public function SetValue($value) {}

}
