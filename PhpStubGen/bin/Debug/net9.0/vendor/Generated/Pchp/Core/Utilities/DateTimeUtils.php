<?php
declare(strict_types=1);

namespace Pchp\Core\Utilities;

/**
 * Stub generated from .NET type Pchp.Core.Utilities.DateTimeUtils
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DateTimeUtils
{
    /**
     * Converts  representing UTC time to UNIX timestamp.
     * @param \System\DateTime $dt Time.
     * @return int Unix timestamp.
     */
    public static function UtcToUnixTimeStamp($dt) {}

    /**
     * @param \System\DateTime $dt
     * @return float
     */
    public static function UtcToUnixTimeStampFloat($dt) {}

    /**
     * Converts UNIX timestamp to  representing UTC time.
     * @param int $ts Unix timestamp.
     * @return \System\DateTime Time.
     */
    public static function UnixTimeStampToUtc($ts) {}

}
