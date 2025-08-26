<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.StringFormat
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class StringFormat extends \System\MarshalByRefObject implements \System\ICloneable, \System\IDisposable
{
    /**
     * @var \System\Drawing\StringAlignment
     */
    public $Alignment;

    /**
     * @var int
     */
    public $DigitSubstitutionLanguage;

    /**
     * @var \System\Drawing\StringDigitSubstitute
     */
    public $DigitSubstitutionMethod;

    /**
     * @var \System\Drawing\StringFormatFlags
     */
    public $FormatFlags;

    /**
     * @var \System\Drawing\StringFormat
     */
    public static $GenericDefault;

    /**
     * @var \System\Drawing\StringFormat
     */
    public static $GenericTypographic;

    /**
     * @var \System\Drawing\Text\HotkeyPrefix
     */
    public $HotkeyPrefix;

    /**
     * @var \System\Drawing\StringAlignment
     */
    public $LineAlignment;

    /**
     * @var \System\Drawing\StringTrimming
     */
    public $Trimming;

    /**
     * @return \System\Object
     */
    public function Clone() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param int $language
     * @param \System\Drawing\StringDigitSubstitute $substitute
     * @return void
     */
    public function SetDigitSubstitution($language, $substitute) {}

    /**
     * @param array $ranges
     * @return void
     */
    public function SetMeasurableCharacterRanges($ranges) {}

    /**
     * @param float $firstTabOffset
     * @param array $tabStops
     * @return void
     */
    public function SetTabStops($firstTabOffset, $tabStops) {}

    /**
     * @return string
     */
    public function ToString() {}

}
