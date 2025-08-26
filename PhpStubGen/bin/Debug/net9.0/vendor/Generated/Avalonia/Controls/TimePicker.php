<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.TimePicker
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A control to allow the user to select a time.
 */
class TimePicker extends \Avalonia\Controls\Primitives\TemplatedControl
{
    /**
     * @var int
     * Gets or sets the minute increment in the picker
     */
    public $MinuteIncrement;

    /**
     * @var int
     * Gets or sets the second increment in the picker
     */
    public $SecondIncrement;

    /**
     * @var string
     * Gets or sets the clock identifier, either 12HourClock or 24HourClock
     */
    public $ClockIdentifier;

    /**
     * @var bool
     * Gets or sets the use seconds switch, either true or false
     */
    public $UseSeconds;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the  property changes
     * Use: $hook = $this->SelectedTimeChanged->add(callable $callback);
     */
    public $SelectedTimeChanged;

    /**
     * Clear .
     * @return void
     */
    public function Clear() {}

}
