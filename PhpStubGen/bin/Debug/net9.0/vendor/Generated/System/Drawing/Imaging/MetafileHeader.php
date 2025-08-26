<?php
declare(strict_types=1);

namespace System\Drawing\Imaging;

/**
 * Stub generated from .NET type System.Drawing.Imaging.MetafileHeader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MetafileHeader
{
    /**
     * @var \System\Drawing\Rectangle
     */
    public $Bounds;

    /**
     * @var float
     */
    public $DpiX;

    /**
     * @var float
     */
    public $DpiY;

    /**
     * @var int
     */
    public $EmfPlusHeaderSize;

    /**
     * @var int
     */
    public $LogicalDpiX;

    /**
     * @var int
     */
    public $LogicalDpiY;

    /**
     * @var int
     */
    public $MetafileSize;

    /**
     * @var \System\Drawing\Imaging\MetafileType
     */
    public $Type;

    /**
     * @var int
     */
    public $Version;

    /**
     * @var \System\Drawing\Imaging\MetaHeader
     */
    public $WmfHeader;

    /**
     * @return bool
     */
    public function IsDisplay() {}

    /**
     * @return bool
     */
    public function IsEmf() {}

    /**
     * @return bool
     */
    public function IsEmfOrEmfPlus() {}

    /**
     * @return bool
     */
    public function IsEmfPlus() {}

    /**
     * @return bool
     */
    public function IsEmfPlusDual() {}

    /**
     * @return bool
     */
    public function IsEmfPlusOnly() {}

    /**
     * @return bool
     */
    public function IsWmf() {}

    /**
     * @return bool
     */
    public function IsWmfPlaceable() {}

}
