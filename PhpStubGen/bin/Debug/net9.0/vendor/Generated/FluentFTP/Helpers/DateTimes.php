<?php
declare(strict_types=1);

namespace FluentFTP\Helpers;

/**
 * Stub generated from .NET type FluentFTP.Helpers.DateTimes
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods related to FTP tasks
 */
abstract class DateTimes
{
    /**
     * Converts the FTP date string into a DateTime object, without performing any timezone conversion.
     * @param string $dateString The date string
     * @param \FluentFTP\FtpClient $client
     * @param array $formats Date formats to try parsing the value from (eg "yyyyMMddHHmmss")
     * @return \System\DateTime A  object representing the date, or  if there was a problem
     */
    public static function ParseFtpDate($dateString, $client, $formats = null) {}

    /**
     * Generates an FTP date-string from the DateTime object, without performing any timezone conversion.
     * @param \System\DateTime $date The date value
     * @return string A string representing the date
     */
    public static function GenerateFtpDate($date) {}

    /**
     * Generates C# code to create this date.
     * @param \System\DateTime $date
     * @return string
     */
    public static function ToCode($date) {}

}
