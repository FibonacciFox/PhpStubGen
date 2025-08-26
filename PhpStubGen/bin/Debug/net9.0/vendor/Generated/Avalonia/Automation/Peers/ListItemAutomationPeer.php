<?php
declare(strict_types=1);

namespace Avalonia\Automation\Peers;

/**
 * Stub generated from .NET type Avalonia.Automation.Peers.ListItemAutomationPeer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ListItemAutomationPeer extends \Avalonia\Automation\Peers\ContentControlAutomationPeer implements \Avalonia\Automation\Provider\ISelectionItemProvider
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
    public function Select() {}

    /**
     * @return bool
     */
    public function get_IsSelected() {}

    /**
     * @return \Avalonia\Automation\Provider\ISelectionProvider
     */
    public function get_SelectionContainer() {}

    /**
     * Adds the current element to the collection of selected items.
     * @return void
     */
    public function AddToSelection() {}

    /**
     * Removes the current element from the collection of selected items.
     * @return void
     */
    public function RemoveFromSelection() {}

}
