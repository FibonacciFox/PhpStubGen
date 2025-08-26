<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.Font
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Font extends \System\MarshalByRefObject implements \System\ICloneable, \System\IDisposable, \System\Runtime\Serialization\ISerializable
{
    /**
     * @var bool
     */
    public $Bold;

    /**
     * @var \System\Drawing\FontFamily
     */
    public $FontFamily;

    /**
     * @var int
     */
    public $GdiCharSet;

    /**
     * @var bool
     */
    public $GdiVerticalFont;

    /**
     * @var int
     */
    public $Height;

    /**
     * @var bool
     */
    public $IsSystemFont;

    /**
     * @var bool
     */
    public $Italic;

    /**
     * @var string
     */
    public $Name;

    /**
     * @var string
     */
    public $OriginalFontName;

    /**
     * @var float
     */
    public $Size;

    /**
     * @var float
     */
    public $SizeInPoints;

    /**
     * @var bool
     */
    public $Strikeout;

    /**
     * @var \System\Drawing\FontStyle
     */
    public $Style;

    /**
     * @var string
     */
    public $SystemFontName;

    /**
     * @var bool
     */
    public $Underline;

    /**
     * @var \System\Drawing\GraphicsUnit
     */
    public $Unit;

    /**
     * @method \System\Drawing\Font FromLogFont(\System\Object $lf, \System\IntPtr $hdc)
     * @method float GetHeight(\System\Drawing\Graphics $graphics)
     * @method float GetHeight(float $dpi)
     * @method void ToLogFont(\System\Object $logFont, \System\Drawing\Graphics $graphics)
     */
    /**
     * @return \System\Object
     */
    public function Clone() {}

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
     * @param \System\IntPtr $hdc
     * @return \System\Drawing\Font
     */
    public static function FromHdc($hdc) {}

    /**
     * @param \System\IntPtr $hfont
     * @return \System\Drawing\Font
     */
    public static function FromHfont($hfont) {}

    /**
     * @param \System\Object $lf
     * @return \System\Drawing\Font
     */
    public static function FromLogFont($lf) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return float
     */
    public function GetHeight() {}

    /**
     * @return \System\IntPtr
     */
    public function ToHfont() {}

    /**
     * @param \System\Object $logFont
     * @return void
     */
    public function ToLogFont($logFont) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \System\Runtime\Serialization\SerializationInfo $info
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @return void
     */
    public function GetObjectData($info, $context) {}

}
