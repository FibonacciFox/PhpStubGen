<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.UnixDriveInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class UnixDriveInfo
{
    /**
     * @var int
     */
    public $AvailableFreeSpace;

    /**
     * @var string
     */
    public $DriveFormat;

    /**
     * @var \Mono\Unix\UnixDriveType
     */
    public $DriveType;

    /**
     * @var bool
     */
    public $IsReady;

    /**
     * @var string
     */
    public $Name;

    /**
     * @var \Mono\Unix\UnixDirectoryInfo
     */
    public $RootDirectory;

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
     * @var int
     */
    public $MaximumFilenameLength;

    /**
     * @param string $specialFile
     * @return \Mono\Unix\UnixDriveInfo
     */
    public static function GetForSpecialFile($specialFile) {}

    /**
     * @return array
     */
    public static function GetDrives() {}

    /**
     * @return string
     */
    public function ToString() {}

}
