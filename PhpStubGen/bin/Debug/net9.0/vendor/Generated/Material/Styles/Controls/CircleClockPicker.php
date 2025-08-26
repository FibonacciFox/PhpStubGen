<?php
declare(strict_types=1);

namespace Material\Styles\Controls;

/**
 * Stub generated from .NET type Material.Styles.Controls.CircleClockPicker
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class CircleClockPicker extends \Avalonia\Controls\Primitives\TemplatedControl
{
    /**
     * @var int
     */
    public $Minimum;

    /**
     * @var int
     */
    public $Maximum;

    /**
     * @var int
     */
    public $StepFrequency;

    /**
     * @var string
     */
    public $FirstLabelOverride;

    /**
     * @var float
     */
    public $RadiusMultiplier;

    /**
     * @var int
     */
    public $CellShiftNumber;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->AfterDrag->add(callable $callback);
     */
    public $AfterDrag;

}
