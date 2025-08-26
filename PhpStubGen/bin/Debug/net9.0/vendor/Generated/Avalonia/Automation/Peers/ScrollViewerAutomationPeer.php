<?php
declare(strict_types=1);

namespace Avalonia\Automation\Peers;

/**
 * Stub generated from .NET type Avalonia.Automation.Peers.ScrollViewerAutomationPeer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ScrollViewerAutomationPeer extends \Avalonia\Automation\Peers\ControlAutomationPeer implements \Avalonia\Automation\Provider\IScrollProvider
{
    /**
     * @var \Avalonia\Controls\ScrollViewer
     */
    public $Owner;

    /**
     * @var bool
     */
    public $HorizontallyScrollable;

    /**
     * @var float
     */
    public $HorizontalScrollPercent;

    /**
     * @var float
     */
    public $HorizontalViewSize;

    /**
     * @var bool
     */
    public $VerticallyScrollable;

    /**
     * @var float
     */
    public $VerticalScrollPercent;

    /**
     * @var float
     */
    public $VerticalViewSize;

    /**
     * @param \Avalonia\Automation\Provider\ScrollAmount $horizontalAmount
     * @param \Avalonia\Automation\Provider\ScrollAmount $verticalAmount
     * @return void
     */
    public function Scroll($horizontalAmount, $verticalAmount) {}

    /**
     * @param float $horizontalPercent
     * @param float $verticalPercent
     * @return void
     */
    public function SetScrollPercent($horizontalPercent, $verticalPercent) {}

    /**
     * @return bool
     */
    public function get_HorizontallyScrollable() {}

    /**
     * @return float
     */
    public function get_HorizontalScrollPercent() {}

    /**
     * @return float
     */
    public function get_HorizontalViewSize() {}

    /**
     * @return bool
     */
    public function get_VerticallyScrollable() {}

    /**
     * @return float
     */
    public function get_VerticalScrollPercent() {}

    /**
     * @return float
     */
    public function get_VerticalViewSize() {}

}
