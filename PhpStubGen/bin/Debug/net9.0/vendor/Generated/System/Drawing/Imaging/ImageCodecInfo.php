<?php
declare(strict_types=1);

namespace System\Drawing\Imaging;

/**
 * Stub generated from .NET type System.Drawing.Imaging.ImageCodecInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ImageCodecInfo
{
    /**
     * @var \System\Guid
     */
    public $Clsid;

    /**
     * @var string
     */
    public $CodecName;

    /**
     * @var string
     */
    public $DllName;

    /**
     * @var string
     */
    public $FilenameExtension;

    /**
     * @var \System\Drawing\Imaging\ImageCodecFlags
     */
    public $Flags;

    /**
     * @var string
     */
    public $FormatDescription;

    /**
     * @var \System\Guid
     */
    public $FormatID;

    /**
     * @var string
     */
    public $MimeType;

    /**
     * @var array
     */
    public $SignatureMasks;

    /**
     * @var array
     */
    public $SignaturePatterns;

    /**
     * @var int
     */
    public $Version;

    /**
     * @return array
     */
    public static function GetImageDecoders() {}

    /**
     * @return array
     */
    public static function GetImageEncoders() {}

}
