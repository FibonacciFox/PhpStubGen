<?php
declare(strict_types=1);

namespace Material\Styles\Controls;

/**
 * Stub generated from .NET type Material.Styles.Controls.TickBar
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class TickBar extends \Avalonia\Controls\Control
{
    /**
     * @var bool
     */
    public $IsDirectionReversed;

    /**
     * @var \Avalonia\Media\IBrush
     */
    public $InactiveBrush;

    /**
     * @var \Avalonia\Media\IBrush
     */
    public $ActiveBrush;

    /**
     * @var float
     */
    public $Minimum;

    /**
     * @var float
     */
    public $Maximum;

    /**
     * @var float
     */
    public $Value;

    /**
     * @var float
     */
    public $ThicknessTick;

    /**
     * @var float
     */
    public $TickFrequency;

    /**
     * @var \Avalonia\Layout\Orientation
     */
    public $Orientation;

    /**
     * @var \Avalonia\Rect
     */
    public $ReservedSpace;

    /**
     * @param \Avalonia\Media\DrawingContext $dc
     * @return void
     */
    public function Render($dc) {}

}
