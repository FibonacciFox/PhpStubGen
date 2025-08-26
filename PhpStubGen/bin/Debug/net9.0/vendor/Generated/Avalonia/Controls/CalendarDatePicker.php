<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.CalendarDatePicker
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A date selection control that allows the user to select dates from a drop down calendar.
 */
class CalendarDatePicker extends \Avalonia\Controls\Primitives\TemplatedControl
{
    /**
     * @var \Avalonia\Controls\Primitives\CalendarBlackoutDatesCollection
     * Gets a collection of dates that are marked as not selectable.
     */
    public $BlackoutDates;

    /**
     * @var \System\DateTime
     * Gets or sets the date to display.
     */
    public $DisplayDate;

    /**
     * @var \System\DayOfWeek
     * Gets or sets the day that is considered the beginning of the week.
     */
    public $FirstDayOfWeek;

    /**
     * @var bool
     * Gets or sets a value indicating whether the drop-down is open or closed.
     */
    public $IsDropDownOpen;

    /**
     * @var bool
     * Gets or sets a value indicating whether the current date will be highlighted.
     */
    public $IsTodayHighlighted;

    /**
     * @var \Avalonia\Controls\CalendarDatePickerFormat
     * Gets or sets the format that is used to display the selected date.
     */
    public $SelectedDateFormat;

    /**
     * @var string
     */
    public $CustomDateFormatString;

    /**
     * @var string
     * Gets or sets the text that is displayed by the .
     */
    public $Text;

    /**
     * @var string
     */
    public $Watermark;

    /**
     * @var bool
     */
    public $UseFloatingWatermark;

    /**
     * @var \Avalonia\Layout\HorizontalAlignment
     * Gets or sets the horizontal alignment of the content within the control.
     */
    public $HorizontalContentAlignment;

    /**
     * @var \Avalonia\Layout\VerticalAlignment
     * Gets or sets the vertical alignment of the content within the control.
     */
    public $VerticalContentAlignment;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the drop-down is closed.
     * Use: $hook = $this->CalendarClosed->add(callable $callback);
     */
    public $CalendarClosed;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the drop-down is opened.
     * Use: $hook = $this->CalendarOpened->add(callable $callback);
     */
    public $CalendarOpened;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when is assigned a value that cannot be interpreted as a date.
     * Use: $hook = $this->DateValidationError->add(callable $callback);
     */
    public $DateValidationError;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the  property is changed.
     * Use: $hook = $this->SelectedDateChanged->add(callable $callback);
     */
    public $SelectedDateChanged;

    /**
     * Clear .
     * @return void
     */
    public function Clear() {}

}
