<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.DatePickerPresenter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the presenter used for selecting a date for a
 */
class DatePickerPresenter extends \Avalonia\Controls\Primitives\PickerPresenterBase
{
    /**
     * @var \System\DateTimeOffset
     * Gets or sets the current Date for the picker
     */
    public $Date;

    /**
     * @var string
     * Gets or sets the DayFormat
     */
    public $DayFormat;

    /**
     * @var bool
     * Get or sets whether the Day selector is visible
     */
    public $DayVisible;

    /**
     * @var \System\DateTimeOffset
     * Gets or sets the maximum pickable year
     */
    public $MaxYear;

    /**
     * @var \System\DateTimeOffset
     * Gets or sets the minimum pickable year
     */
    public $MinYear;

    /**
     * @var string
     * Gets or sets the month format
     */
    public $MonthFormat;

    /**
     * @var bool
     * Gets or sets whether the month selector is visible
     */
    public $MonthVisible;

    /**
     * @var string
     * Gets or sets the year format
     */
    public $YearFormat;

    /**
     * @var bool
     * Gets or sets whether the year selector is visible
     */
    public $YearVisible;

}
