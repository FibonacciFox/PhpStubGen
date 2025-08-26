<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.RangeBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for controls that display a value within a range.
 */
abstract class RangeBase extends \Avalonia\Controls\Primitives\TemplatedControl
{
    /**
     * @var float
     * Gets or sets the minimum possible value.
     */
    public $Minimum;

    /**
     * @var float
     * Gets or sets the maximum possible value.
     */
    public $Maximum;

    /**
     * @var float
     * Gets or sets the current value.
     */
    public $Value;

    /**
     * @var float
     * Gets or sets the small increment value added or subtracted from the .
     */
    public $SmallChange;

    /**
     * @var float
     * Gets or sets the large increment value added or subtracted from the .
     */
    public $LargeChange;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the  property changes.
     * Use: $hook = $this->ValueChanged->add(callable $callback);
     */
    public $ValueChanged;

}
