<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Calendar
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a control that enables a user to select a date by using a visual calendar display.
 */
class Calendar extends \Avalonia\Controls\Primitives\TemplatedControl
{
    /**
     * @var \System\DayOfWeek
     * Gets or sets the day that is considered the beginning of the week.
     */
    public $FirstDayOfWeek;

    /**
     * @var bool
     * Gets or sets a value indicating whether the current date is highlighted.
     */
    public $IsTodayHighlighted;

    /**
     * @var \Avalonia\Media\IBrush
     */
    public $HeaderBackground;

    /**
     * @var \Avalonia\Controls\CalendarMode
     * Gets or sets a value indicating whether the calendar is displayed in months, years, or decades.
     */
    public $DisplayMode;

    /**
     * @var \Avalonia\Controls\CalendarSelectionMode
     * Gets or sets a value that indicates what kind of selections are allowed.
     */
    public $SelectionMode;

    /**
     * @var bool
     * Gets or sets a value indicating whether tap-to-select range mode is enabled. When enabled, users can tap a start date and then tap an end date to select a range.
     */
    public $AllowTapRangeSelection;

    /**
     * @var \Avalonia\Controls\Primitives\SelectedDatesCollection
     * Gets a collection of selected dates.
     */
    public $SelectedDates;

    /**
     * @var \System\DateTime
     * Gets or sets the date to display.
     */
    public $DisplayDate;

    /**
     * @var \Avalonia\Controls\Primitives\CalendarBlackoutDatesCollection
     * Gets a collection of dates that are marked as not selectable.
     */
    public $BlackoutDates;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->SelectedDatesChanged->add(callable $callback);
     */
    public $SelectedDatesChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the  property is changed.
     * Use: $hook = $this->DisplayDateChanged->add(callable $callback);
     */
    public $DisplayDateChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the  property is changed.
     * Use: $hook = $this->DisplayModeChanged->add(callable $callback);
     */
    public $DisplayModeChanged;

    /**
     * @return string
     */
    public function ToString() {}

}
