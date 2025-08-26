<?php
declare(strict_types=1);

namespace System\IO;

/**
 * Stub generated from .NET type System.IO.DriveInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DriveInfo implements \System\Runtime\Serialization\ISerializable
{
    /**
     * @var string
     */
    public $Name;

    /**
     * @var bool
     */
    public $IsReady;

    /**
     * @var \System\IO\DirectoryInfo
     */
    public $RootDirectory;

    /**
     * @var \System\IO\DriveType
     */
    public $DriveType;

    /**
     * @var string
     */
    public $DriveFormat;

    /**
     * @var int
     */
    public $AvailableFreeSpace;

    /**
     * @var int
     */
    public $TotalFreeSpace;

    /**
     * @var int
     */
    public $TotalSize;

    /**
     * @var string
     */
    public $VolumeLabel;

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return array
     */
    public static function GetDrives() {}

    /**
     * @param \System\Runtime\Serialization\SerializationInfo $info
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @return void
     */
    public function GetObjectData($info, $context) {}

}
