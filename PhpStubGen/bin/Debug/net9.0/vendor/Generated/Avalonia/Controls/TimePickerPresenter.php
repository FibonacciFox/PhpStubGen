<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.TimePickerPresenter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the presenter used for selecting a time. Intended for use with but can be used independently
 */
class TimePickerPresenter extends \Avalonia\Controls\Primitives\PickerPresenterBase
{
    /**
     * @var int
     * Gets or sets the minute increment in the selector
     */
    public $MinuteIncrement;

    /**
     * @var int
     * Gets or sets the second increment in the selector
     */
    public $SecondIncrement;

    /**
     * @var string
     * Gets or sets the current clock identifier, either 12HourClock or 24HourClock
     */
    public $ClockIdentifier;

    /**
     * @var bool
     * Gets or sets the current clock identifier, either 12HourClock or 24HourClock
     */
    public $UseSeconds;

    /**
     * @var \System\TimeSpan
     * Gets or sets the current time
     */
    public $Time;

}
