<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.FontFamily
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class FontFamily extends \System\MarshalByRefObject implements \System\IDisposable
{
    /**
     * @var array
     */
    public static $Families;

    /**
     * @var \System\Drawing\FontFamily
     */
    public static $GenericMonospace;

    /**
     * @var \System\Drawing\FontFamily
     */
    public static $GenericSansSerif;

    /**
     * @var \System\Drawing\FontFamily
     */
    public static $GenericSerif;

    /**
     * @var string
     */
    public $Name;

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @param \System\Drawing\FontStyle $style
     * @return int
     */
    public function GetCellAscent($style) {}

    /**
     * @param \System\Drawing\FontStyle $style
     * @return int
     */
    public function GetCellDescent($style) {}

    /**
     * @param \System\Drawing\FontStyle $style
     * @return int
     */
    public function GetEmHeight($style) {}

    /**
     * @param \System\Drawing\Graphics $graphics
     * @return array
     */
    public static function GetFamilies($graphics) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Drawing\FontStyle $style
     * @return int
     */
    public function GetLineSpacing($style) {}

    /**
     * @param int $language
     * @return string
     */
    public function GetName($language) {}

    /**
     * @param \System\Drawing\FontStyle $style
     * @return bool
     */
    public function IsStyleAvailable($style) {}

    /**
     * @return string
     */
    public function ToString() {}

}
