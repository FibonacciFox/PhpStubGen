<?php
declare(strict_types=1);

namespace Material\Styles\Assists;

/**
 * Stub generated from .NET type Material.Styles.Assists.TimePickerAssist
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class TimePickerAssist
{
    /**
     * @param \Avalonia\Controls\TimePicker $element
     * @return string
     */
    public static function GetDateTimeFormat($element) {}

    /**
     * @param \Avalonia\Controls\TimePicker $element
     * @param string $value
     * @return void
     */
    public static function SetDateTimeFormat($element, $value) {}

    /**
     * @param \Avalonia\Controls\TimePicker $element
     * @return bool
     */
    public static function GetCanSelectSeconds($element) {}

    /**
     * @param \Avalonia\Controls\TimePicker $element
     * @param bool $value
     * @return void
     */
    public static function SetCanSelectSeconds($element, $value) {}

}
