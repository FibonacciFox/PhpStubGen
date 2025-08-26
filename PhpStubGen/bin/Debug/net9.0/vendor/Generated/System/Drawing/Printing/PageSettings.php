<?php
declare(strict_types=1);

namespace System\Drawing\Printing;

/**
 * Stub generated from .NET type System.Drawing.Printing.PageSettings
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PageSettings implements \System\ICloneable
{
    /**
     * @var \System\Drawing\Rectangle
     */
    public $Bounds;

    /**
     * @var bool
     */
    public $Color;

    /**
     * @var float
     */
    public $HardMarginX;

    /**
     * @var float
     */
    public $HardMarginY;

    /**
     * @var bool
     */
    public $Landscape;

    /**
     * @var \System\Drawing\Printing\Margins
     */
    public $Margins;

    /**
     * @var \System\Drawing\Printing\PaperSize
     */
    public $PaperSize;

    /**
     * @var \System\Drawing\Printing\PaperSource
     */
    public $PaperSource;

    /**
     * @var \System\Drawing\RectangleF
     */
    public $PrintableArea;

    /**
     * @var \System\Drawing\Printing\PrinterResolution
     */
    public $PrinterResolution;

    /**
     * @var \System\Drawing\Printing\PrinterSettings
     */
    public $PrinterSettings;

    /**
     * @return \System\Object
     */
    public function Clone() {}

    /**
     * @param \System\IntPtr $hdevmode
     * @return void
     */
    public function CopyToHdevmode($hdevmode) {}

    /**
     * @param \System\IntPtr $hdevmode
     * @return void
     */
    public function SetHdevmode($hdevmode) {}

    /**
     * @return string
     */
    public function ToString() {}

}
