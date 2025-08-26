<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.CalendarDatePickerDateValidationErrorEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides data for the  event.
 */
class CalendarDatePickerDateValidationErrorEventArgs extends \System\EventArgs
{
    /**
     * @var \System\Exception
     * Gets the initial exception associated with the  event.
     */
    public $Exception;

    /**
     * @var string
     * Gets the text that caused the  event.
     */
    public $Text;

    /**
     * @var bool
     * Gets or sets a value indicating whether  should be thrown.
     */
    public $ThrowException;

}
