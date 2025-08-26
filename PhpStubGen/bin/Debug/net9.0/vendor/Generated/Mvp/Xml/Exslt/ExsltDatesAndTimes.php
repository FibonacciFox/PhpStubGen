<?php
declare(strict_types=1);

namespace Mvp\Xml\Exslt;

/**
 * Stub generated from .NET type Mvp.Xml.Exslt.ExsltDatesAndTimes
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ExsltDatesAndTimes
{
    /**
     * @method string DateTime(string $s)
     * @method string date_time(string $d)
     * @method string Date(string $d)
     * @method string date(string $d)
     * @method string Time(string $d)
     * @method string time(string $d)
     * @method float Year(string $d)
     * @method float year(string $d)
     * @method bool LeapYear(string $d)
     * @method bool leap_year(string $d)
     * @method float MonthInYear(string $d)
     * @method float month_in_year(string $d)
     * @method float WeekInYear(string $d)
     * @method float week_in_year(string $d)
     * @method float WeekInMonth(string $d)
     * @method float week_in_month(string $d)
     * @method float DayInYear(string $d)
     * @method float day_in_year(string $d)
     * @method float DayInWeek(string $d)
     * @method float day_in_week(string $d)
     * @method float DayInMonth(string $d)
     * @method float day_in_month(string $d)
     * @method float DayOfWeekInMonth(string $d)
     * @method float day_of_week_in_month(string $d)
     * @method float HourInDay(string $d)
     * @method float hour_in_day(string $d)
     * @method float MinuteInHour(string $d)
     * @method float minute_in_hour(string $d)
     * @method float SecondInMinute(string $d)
     * @method float second_in_minute(string $d)
     * @method string DayName(string $d)
     * @method string day_name(string $d)
     * @method string DayAbbreviation(string $d)
     * @method string day_abbreviation(string $d)
     * @method string MonthName(string $d)
     * @method string month_name(string $d)
     * @method string MonthAbbreviation(string $d)
     * @method string month_abbreviation(string $d)
     * @method float Seconds(string $datetime)
     * @method float seconds(string $datetime)
     * @method string Duration(float $seconds)
     * @method string duration(float $seconds)
     */
    /**
     * @return string
     */
    public function DateTime() {}

    /**
     * @return string
     */
    public function date_time() {}

    /**
     * @return string
     */
    public function Date() {}

    /**
     * @return string
     */
    public function date() {}

    /**
     * @return string
     */
    public function Time() {}

    /**
     * @return string
     */
    public function time() {}

    /**
     * @return float
     */
    public function Year() {}

    /**
     * @return float
     */
    public function year() {}

    /**
     * @return bool
     */
    public function LeapYear() {}

    /**
     * @return bool
     */
    public function leap_year() {}

    /**
     * @return float
     */
    public function MonthInYear() {}

    /**
     * @return float
     */
    public function month_in_year() {}

    /**
     * @return float
     */
    public function WeekInYear() {}

    /**
     * @return float
     */
    public function week_in_year() {}

    /**
     * @return float
     */
    public function WeekInMonth() {}

    /**
     * @return float
     */
    public function week_in_month() {}

    /**
     * @return float
     */
    public function DayInYear() {}

    /**
     * @return float
     */
    public function day_in_year() {}

    /**
     * @return float
     */
    public function DayInWeek() {}

    /**
     * @return float
     */
    public function day_in_week() {}

    /**
     * @return float
     */
    public function DayInMonth() {}

    /**
     * @return float
     */
    public function day_in_month() {}

    /**
     * @return float
     */
    public function DayOfWeekInMonth() {}

    /**
     * @return float
     */
    public function day_of_week_in_month() {}

    /**
     * @return float
     */
    public function HourInDay() {}

    /**
     * @return float
     */
    public function hour_in_day() {}

    /**
     * @return float
     */
    public function MinuteInHour() {}

    /**
     * @return float
     */
    public function minute_in_hour() {}

    /**
     * @return float
     */
    public function SecondInMinute() {}

    /**
     * @return float
     */
    public function second_in_minute() {}

    /**
     * @return string
     */
    public function DayName() {}

    /**
     * @return string
     */
    public function day_name() {}

    /**
     * @return string
     */
    public function DayAbbreviation() {}

    /**
     * @return string
     */
    public function day_abbreviation() {}

    /**
     * @return string
     */
    public function MonthName() {}

    /**
     * @return string
     */
    public function month_name() {}

    /**
     * @return string
     */
    public function MonthAbbreviation() {}

    /**
     * @return string
     */
    public function month_abbreviation() {}

    /**
     * @param string $d
     * @param string $format
     * @return string
     */
    public function FormatDate($d, $format) {}

    /**
     * @param string $d
     * @param string $format
     * @return string
     */
    public function format_date($d, $format) {}

    /**
     * @param string $d
     * @param string $format
     * @return string
     */
    public function ParseDate($d, $format) {}

    /**
     * @param string $d
     * @param string $format
     * @return string
     */
    public function parse_date($d, $format) {}

    /**
     * @param string $start
     * @param string $end
     * @return string
     */
    public function Difference($start, $end) {}

    /**
     * @param string $start
     * @param string $end
     * @return string
     */
    public function difference($start, $end) {}

    /**
     * @param string $datetime
     * @param string $duration
     * @return string
     */
    public function Add($datetime, $duration) {}

    /**
     * @param string $datetime
     * @param string $duration
     * @return string
     */
    public function add($datetime, $duration) {}

    /**
     * @param string $duration1
     * @param string $duration2
     * @return string
     */
    public function AddDuration($duration1, $duration2) {}

    /**
     * @param string $duration1
     * @param string $duration2
     * @return string
     */
    public function add_duration($duration1, $duration2) {}

    /**
     * @return float
     */
    public function Seconds() {}

    /**
     * @return float
     */
    public function seconds() {}

    /**
     * @param \System\Xml\XPath\XPathNodeIterator $iterator
     * @return string
     */
    public function Sum($iterator) {}

    /**
     * @param \System\Xml\XPath\XPathNodeIterator $iterator
     * @return string
     */
    public function sum($iterator) {}

    /**
     * @return string
     */
    public function Duration() {}

    /**
     * @return string
     */
    public function duration() {}

}
