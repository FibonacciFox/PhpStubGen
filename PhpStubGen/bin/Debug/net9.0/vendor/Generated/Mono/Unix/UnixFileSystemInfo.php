<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.UnixFileSystemInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class UnixFileSystemInfo
{
    /**
     * @var string
     */
    public $FullName;

    /**
     * @var string
     */
    public $Name;

    /**
     * @var bool
     */
    public $Exists;

    /**
     * @var int
     */
    public $Device;

    /**
     * @var int
     */
    public $Inode;

    /**
     * @var \Mono\Unix\Native\FilePermissions
     */
    public $Protection;

    /**
     * @var \Mono\Unix\FileTypes
     */
    public $FileType;

    /**
     * @var \Mono\Unix\FileAccessPermissions
     */
    public $FileAccessPermissions;

    /**
     * @var \Mono\Unix\FileSpecialAttributes
     */
    public $FileSpecialAttributes;

    /**
     * @var int
     */
    public $LinkCount;

    /**
     * @var \Mono\Unix\UnixUserInfo
     */
    public $OwnerUser;

    /**
     * @var int
     */
    public $OwnerUserId;

    /**
     * @var \Mono\Unix\UnixGroupInfo
     */
    public $OwnerGroup;

    /**
     * @var int
     */
    public $OwnerGroupId;

    /**
     * @var int
     */
    public $DeviceType;

    /**
     * @var int
     */
    public $Length;

    /**
     * @var int
     */
    public $BlockSize;

    /**
     * @var int
     */
    public $BlocksAllocated;

    /**
     * @var \System\DateTime
     */
    public $LastAccessTime;

    /**
     * @var \System\DateTime
     */
    public $LastAccessTimeUtc;

    /**
     * @var \System\DateTime
     */
    public $LastWriteTime;

    /**
     * @var \System\DateTime
     */
    public $LastWriteTimeUtc;

    /**
     * @var \System\DateTime
     */
    public $LastStatusChangeTime;

    /**
     * @var \System\DateTime
     */
    public $LastStatusChangeTimeUtc;

    /**
     * @var bool
     */
    public $IsDirectory;

    /**
     * @var bool
     */
    public $IsCharacterDevice;

    /**
     * @var bool
     */
    public $IsBlockDevice;

    /**
     * @var bool
     */
    public $IsRegularFile;

    /**
     * @var bool
     */
    public $IsFifo;

    /**
     * @var bool
     */
    public $IsSymbolicLink;

    /**
     * @var bool
     */
    public $IsSocket;

    /**
     * @var bool
     */
    public $IsSetUser;

    /**
     * @var bool
     */
    public $IsSetGroup;

    /**
     * @var bool
     */
    public $IsSticky;

    /**
     * @method void SetOwner(int $owner, int $group)
     * @method void SetOwner(string $owner, string $group)
     * @method void SetOwner(\Mono\Unix\UnixUserInfo $owner)
     * @method void SetOwner(\Mono\Unix\UnixUserInfo $owner, \Mono\Unix\UnixGroupInfo $group)
     */
    /**
     * @param \Mono\Unix\Native\AccessModes $mode
     * @return bool
     */
    public function CanAccess($mode) {}

    /**
     * @param string $path
     * @return \Mono\Unix\UnixFileSystemInfo
     */
    public function CreateLink($path) {}

    /**
     * @param string $path
     * @return \Mono\Unix\UnixSymbolicLinkInfo
     */
    public function CreateSymbolicLink($path) {}

    /**
     * @return void
     */
    public function Delete() {}

    /**
     * @param \Mono\Unix\Native\PathconfName $name
     * @return int
     */
    public function GetConfigurationValue($name) {}

    /**
     * @return void
     */
    public function Refresh() {}

    /**
     * @param int $length
     * @return void
     */
    public function SetLength($length) {}

    /**
     * @param string $owner
     * @return void
     */
    public function SetOwner($owner) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return \Mono\Unix\Native\Stat
     */
    public function ToStat() {}

    /**
     * @param string $path
     * @return \Mono\Unix\UnixFileSystemInfo
     */
    public static function GetFileSystemEntry($path) {}

}
