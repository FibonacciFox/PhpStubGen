<?php
declare(strict_types=1);

namespace Avalonia\Automation\Peers;

/**
 * Stub generated from .NET type Avalonia.Automation.Peers.SelectingItemsControlAutomationPeer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class SelectingItemsControlAutomationPeer extends \Avalonia\Automation\Peers\ItemsControlAutomationPeer implements \Avalonia\Automation\Provider\ISelectionProvider
{
    /**
     * @var bool
     */
    public $CanSelectMultiple;

    /**
     * @var bool
     */
    public $IsSelectionRequired;

    /**
     * @return bool
     */
    public function get_CanSelectMultiple() {}

    /**
     * @return bool
     */
    public function get_IsSelectionRequired() {}

}
