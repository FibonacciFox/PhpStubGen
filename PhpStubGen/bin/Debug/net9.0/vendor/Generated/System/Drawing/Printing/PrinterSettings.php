<?php
declare(strict_types=1);

namespace System\Drawing\Printing;

/**
 * Stub generated from .NET type System.Drawing.Printing.PrinterSettings
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PrinterSettings implements \System\ICloneable
{
    /**
     * @var bool
     */
    public $CanDuplex;

    /**
     * @var bool
     */
    public $Collate;

    /**
     * @var int
     */
    public $Copies;

    /**
     * @var \System\Drawing\Printing\PageSettings
     */
    public $DefaultPageSettings;

    /**
     * @var \System\Drawing\Printing\Duplex
     */
    public $Duplex;

    /**
     * @var int
     */
    public $FromPage;

    /**
     * @var \System\Drawing\Printing\PrinterSettings\StringCollection
     */
    public static $InstalledPrinters;

    /**
     * @var bool
     */
    public $IsDefaultPrinter;

    /**
     * @var bool
     */
    public $IsPlotter;

    /**
     * @var bool
     */
    public $IsValid;

    /**
     * @var int
     */
    public $LandscapeAngle;

    /**
     * @var int
     */
    public $MaximumCopies;

    /**
     * @var int
     */
    public $MaximumPage;

    /**
     * @var int
     */
    public $MinimumPage;

    /**
     * @var \System\Drawing\Printing\PrinterSettings\PaperSizeCollection
     */
    public $PaperSizes;

    /**
     * @var \System\Drawing\Printing\PrinterSettings\PaperSourceCollection
     */
    public $PaperSources;

    /**
     * @var string
     */
    public $PrinterName;

    /**
     * @var \System\Drawing\Printing\PrinterSettings\PrinterResolutionCollection
     */
    public $PrinterResolutions;

    /**
     * @var string
     */
    public $PrintFileName;

    /**
     * @var \System\Drawing\Printing\PrintRange
     */
    public $PrintRange;

    /**
     * @var bool
     */
    public $PrintToFile;

    /**
     * @var bool
     */
    public $SupportsColor;

    /**
     * @var int
     */
    public $ToPage;

    /**
     * @method \System\Drawing\Graphics CreateMeasurementGraphics(bool $honorOriginAtMargins)
     * @method \System\Drawing\Graphics CreateMeasurementGraphics(\System\Drawing\Printing\PageSettings $pageSettings)
     * @method \System\Drawing\Graphics CreateMeasurementGraphics(\System\Drawing\Printing\PageSettings $pageSettings, bool $honorOriginAtMargins)
     * @method \System\IntPtr GetHdevmode(\System\Drawing\Printing\PageSettings $pageSettings)
     * @method bool IsDirectPrintingSupported(\System\Drawing\Imaging\ImageFormat $imageFormat)
     */
    /**
     * @return \System\Object
     */
    public function Clone() {}

    /**
     * @return \System\Drawing\Graphics
     */
    public function CreateMeasurementGraphics() {}

    /**
     * @return \System\IntPtr
     */
    public function GetHdevmode() {}

    /**
     * @return \System\IntPtr
     */
    public function GetHdevnames() {}

    /**
     * @param \System\Drawing\Image $image
     * @return bool
     */
    public function IsDirectPrintingSupported($image) {}

    /**
     * @param \System\IntPtr $hdevmode
     * @return void
     */
    public function SetHdevmode($hdevmode) {}

    /**
     * @param \System\IntPtr $hdevnames
     * @return void
     */
    public function SetHdevnames($hdevnames) {}

    /**
     * @return string
     */
    public function ToString() {}

}
