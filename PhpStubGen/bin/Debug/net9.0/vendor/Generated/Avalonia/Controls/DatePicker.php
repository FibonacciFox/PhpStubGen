<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.DatePicker
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A control to allow the user to select a date
 */
class DatePicker extends \Avalonia\Controls\Primitives\TemplatedControl
{
    /**
     * @var string
     */
    public $DayFormat;

    /**
     * @var bool
     * Gets or sets whether the day is visible
     */
    public $DayVisible;

    /**
     * @var \System\DateTimeOffset
     * Gets or sets the maximum year for the picker
     */
    public $MaxYear;

    /**
     * @var \System\DateTimeOffset
     * Gets or sets the minimum year for the picker
     */
    public $MinYear;

    /**
     * @var string
     * Gets or sets the month format
     */
    public $MonthFormat;

    /**
     * @var bool
     * Gets or sets whether the month is visible
     */
    public $MonthVisible;

    /**
     * @var string
     * Gets or sets the year format
     */
    public $YearFormat;

    /**
     * @var bool
     * Gets or sets whether the year is visible
     */
    public $YearVisible;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the  changes
     * Use: $hook = $this->SelectedDateChanged->add(callable $callback);
     */
    public $SelectedDateChanged;

    /**
     * Clear .
     * @return void
     */
    public function Clear() {}

}
