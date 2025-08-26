<?php
declare(strict_types=1);

namespace Avalonia\Automation\Peers;

/**
 * Stub generated from .NET type Avalonia.Automation.Peers.RangeBaseAutomationPeer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class RangeBaseAutomationPeer extends \Avalonia\Automation\Peers\ControlAutomationPeer implements \Avalonia\Automation\Provider\IRangeValueProvider
{
    /**
     * @var \Avalonia\Controls\Primitives\RangeBase
     */
    public $Owner;

    /**
     * @var bool
     */
    public $IsReadOnly;

    /**
     * @var float
     */
    public $Maximum;

    /**
     * @var float
     */
    public $Minimum;

    /**
     * @var float
     */
    public $Value;

    /**
     * @var float
     */
    public $SmallChange;

    /**
     * @var float
     */
    public $LargeChange;

    /**
     * @param float $value
     * @return void
     */
    public function SetValue($value) {}

    /**
     * @return bool
     */
    public function get_IsReadOnly() {}

    /**
     * @return float
     */
    public function get_Minimum() {}

    /**
     * @return float
     */
    public function get_Maximum() {}

    /**
     * @return float
     */
    public function get_Value() {}

    /**
     * @return float
     */
    public function get_LargeChange() {}

    /**
     * @return float
     */
    public function get_SmallChange() {}

}
