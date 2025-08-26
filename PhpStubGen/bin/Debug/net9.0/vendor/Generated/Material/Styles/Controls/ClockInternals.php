<?php
declare(strict_types=1);

namespace Material\Styles\Controls;

/**
 * Stub generated from .NET type Material.Styles.Controls.ClockInternals
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ClockInternals
{
    /**
     * @var \Material\Styles\Controls\ClockInternals\TimeFormatToCellShiftConverter
     */
    public static $TimeFormatToCellShiftConverterInstance;

    /**
     * @param \Material\Styles\Controls\Clock $element
     * @return bool
     */
    public static function GetIsAm($element) {}

    /**
     * @param \Material\Styles\Controls\Clock $element
     * @param bool $value
     * @return void
     */
    public static function SetIsAm($element, $value) {}

    /**
     * @param int $twentyFourFormattedHours
     * @return int
     */
    public static function ConvertTo12FormattedHours($twentyFourFormattedHours) {}

    /**
     * @param int $twelveFormattedHours
     * @param bool $isAm
     * @return int
     */
    public static function ConvertTo24FormattedHours($twelveFormattedHours, $isAm) {}

    /**
     * @param int $twentyFourFormattedHours
     * @return bool
     */
    public static function IsAm($twentyFourFormattedHours) {}

}
