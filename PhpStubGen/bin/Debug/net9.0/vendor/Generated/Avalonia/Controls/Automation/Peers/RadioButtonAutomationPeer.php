<?php
declare(strict_types=1);

namespace Avalonia\Controls\Automation\Peers;

/**
 * Stub generated from .NET type Avalonia.Controls.Automation.Peers.RadioButtonAutomationPeer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RadioButtonAutomationPeer extends \Avalonia\Automation\Peers\ToggleButtonAutomationPeer implements \Avalonia\Automation\Provider\ISelectionItemProvider
{
    /**
     * @var bool
     */
    public $IsSelected;

    /**
     * @var \Avalonia\Automation\Provider\ISelectionProvider
     */
    public $SelectionContainer;

    /**
     * @return void
     */
    public function AddToSelection() {}

    /**
     * @return void
     */
    public function RemoveFromSelection() {}

    /**
     * @return void
     */
    public function Select() {}

    /**
     * @return bool
     */
    public function get_IsSelected() {}

    /**
     * @return \Avalonia\Automation\Provider\ISelectionProvider
     */
    public function get_SelectionContainer() {}

}
