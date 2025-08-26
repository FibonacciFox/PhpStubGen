<?php
declare(strict_types=1);

namespace Mono\Unix\Native;

/**
 * Stub generated from .NET type Mono.Unix.Native.NativeConvert
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class NativeConvert
{
    /**
     * @method \System\DateTime ToDateTime(int $time, int $nanoTime)
     * @method \Mono\Unix\Native\OpenFlags ToOpenFlags(\System\IO\FileMode $mode, \System\IO\FileAccess $access)
     * @method string ToFopenMode(\System\IO\FileMode $mode)
     * @method string ToFopenMode(\System\IO\FileMode $mode, \System\IO\FileAccess $access)
     * @method \System\Net\IPAddress ToIPAddress(\Mono\Unix\Native\In6Addr $address)
     * @method bool TryCopy(\System\IntPtr $source, int $size, \Mono\Unix\Native\Sockaddr $destination)
     * @method bool TryCopy(\Mono\Unix\Native\SockaddrIn $source, \System\IntPtr $destination)
     * @method bool TryCopy(\System\IntPtr $source, \Mono\Unix\Native\SockaddrIn $destination)
     * @method bool TryCopy(\Mono\Unix\Native\SockaddrIn6 $source, \System\IntPtr $destination)
     * @method bool TryCopy(\System\IntPtr $source, \Mono\Unix\Native\SockaddrIn6 $destination)
     */
    /**
     * @param \Mono\Unix\Native\RealTimeSignum $sig
     * @return int
     */
    public static function FromRealTimeSignum($sig) {}

    /**
     * @param int $offset
     * @return \Mono\Unix\Native\RealTimeSignum
     */
    public static function ToRealTimeSignum($offset) {}

    /**
     * @param string $value
     * @return \Mono\Unix\Native\FilePermissions
     */
    public static function FromOctalPermissionString($value) {}

    /**
     * @param \Mono\Unix\Native\FilePermissions $value
     * @return string
     */
    public static function ToOctalPermissionString($value) {}

    /**
     * @param string $value
     * @return \Mono\Unix\Native\FilePermissions
     */
    public static function FromUnixPermissionString($value) {}

    /**
     * @param \Mono\Unix\Native\FilePermissions $value
     * @return string
     */
    public static function ToUnixPermissionString($value) {}

    /**
     * @param int $time
     * @return \System\DateTime
     */
    public static function ToDateTime($time) {}

    /**
     * @param \System\DateTime $time
     * @return int
     */
    public static function FromDateTime($time) {}

    /**
     * @param int $time
     * @return \System\DateTime
     */
    public static function FromTimeT($time) {}

    /**
     * @param \System\DateTime $time
     * @return int
     */
    public static function ToTimeT($time) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\OpenFlags
     */
    public static function ToOpenFlags($value) {}

    /**
     * @param \System\IO\FileAccess $access
     * @return string
     */
    public static function ToFopenMode($access) {}

    /**
     * @param \Mono\Unix\Native\MremapFlags $value
     * @return int
     */
    public static function FromMremapFlags($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\MremapFlags
     */
    public static function ToMremapFlags($value) {}

    /**
     * @param \System\Net\IPAddress $address
     * @return \Mono\Unix\Native\InAddr
     */
    public static function ToInAddr($address) {}

    /**
     * @param \Mono\Unix\Native\InAddr $address
     * @return \System\Net\IPAddress
     */
    public static function ToIPAddress($address) {}

    /**
     * @param \System\Net\IPAddress $address
     * @return \Mono\Unix\Native\In6Addr
     */
    public static function ToIn6Addr($address) {}

    /**
     * @param \Mono\Unix\Native\Sockaddr $source
     * @param \System\IntPtr $destination
     * @return bool
     */
    public static function TryCopy($source, $destination) {}

    /**
     * @param \Mono\Unix\Native\AccessModes $value
     * @return int
     */
    public static function FromAccessModes($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\AccessModes
     */
    public static function ToAccessModes($value) {}

    /**
     * @param \Mono\Unix\Native\AtFlags $value
     * @return int
     */
    public static function FromAtFlags($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\AtFlags
     */
    public static function ToAtFlags($value) {}

    /**
     * @param \Mono\Unix\Native\ConfstrName $value
     * @return int
     */
    public static function FromConfstrName($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\ConfstrName
     */
    public static function ToConfstrName($value) {}

    /**
     * @param \Mono\Unix\Native\DirectoryNotifyFlags $value
     * @return int
     */
    public static function FromDirectoryNotifyFlags($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\DirectoryNotifyFlags
     */
    public static function ToDirectoryNotifyFlags($value) {}

    /**
     * @param \Mono\Unix\Native\EpollEvents $value
     * @return int
     */
    public static function FromEpollEvents($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\EpollEvents
     */
    public static function ToEpollEvents($value) {}

    /**
     * @param \Mono\Unix\Native\EpollFlags $value
     * @return int
     */
    public static function FromEpollFlags($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\EpollFlags
     */
    public static function ToEpollFlags($value) {}

    /**
     * @param \Mono\Unix\Native\Errno $value
     * @return int
     */
    public static function FromErrno($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\Errno
     */
    public static function ToErrno($value) {}

    /**
     * @param \Mono\Unix\Native\FcntlCommand $value
     * @return int
     */
    public static function FromFcntlCommand($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\FcntlCommand
     */
    public static function ToFcntlCommand($value) {}

    /**
     * @param \Mono\Unix\Native\FilePermissions $value
     * @return int
     */
    public static function FromFilePermissions($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\FilePermissions
     */
    public static function ToFilePermissions($value) {}

    /**
     * @param \Mono\Unix\Native\LockType $value
     * @return int
     */
    public static function FromLockType($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\LockType
     */
    public static function ToLockType($value) {}

    /**
     * @param \Mono\Unix\Native\LockfCommand $value
     * @return int
     */
    public static function FromLockfCommand($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\LockfCommand
     */
    public static function ToLockfCommand($value) {}

    /**
     * @param \Mono\Unix\Native\MemfdFlags $value
     * @return int
     */
    public static function FromMemfdFlags($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\MemfdFlags
     */
    public static function ToMemfdFlags($value) {}

    /**
     * @param \Mono\Unix\Native\MessageFlags $value
     * @return int
     */
    public static function FromMessageFlags($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\MessageFlags
     */
    public static function ToMessageFlags($value) {}

    /**
     * @param \Mono\Unix\Native\MlockallFlags $value
     * @return int
     */
    public static function FromMlockallFlags($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\MlockallFlags
     */
    public static function ToMlockallFlags($value) {}

    /**
     * @param \Mono\Unix\Native\MmapFlags $value
     * @return int
     */
    public static function FromMmapFlags($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\MmapFlags
     */
    public static function ToMmapFlags($value) {}

    /**
     * @param \Mono\Unix\Native\MmapProts $value
     * @return int
     */
    public static function FromMmapProts($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\MmapProts
     */
    public static function ToMmapProts($value) {}

    /**
     * @param \Mono\Unix\Native\MountFlags $value
     * @return int
     */
    public static function FromMountFlags($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\MountFlags
     */
    public static function ToMountFlags($value) {}

    /**
     * @param \Mono\Unix\Native\MsyncFlags $value
     * @return int
     */
    public static function FromMsyncFlags($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\MsyncFlags
     */
    public static function ToMsyncFlags($value) {}

    /**
     * @param \Mono\Unix\Native\OpenFlags $value
     * @return int
     */
    public static function FromOpenFlags($value) {}

    /**
     * @param \Mono\Unix\Native\PathconfName $value
     * @return int
     */
    public static function FromPathconfName($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\PathconfName
     */
    public static function ToPathconfName($value) {}

    /**
     * @param \Mono\Unix\Native\PollEvents $value
     * @return int
     */
    public static function FromPollEvents($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\PollEvents
     */
    public static function ToPollEvents($value) {}

    /**
     * @param \Mono\Unix\Native\PosixFadviseAdvice $value
     * @return int
     */
    public static function FromPosixFadviseAdvice($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\PosixFadviseAdvice
     */
    public static function ToPosixFadviseAdvice($value) {}

    /**
     * @param \Mono\Unix\Native\PosixMadviseAdvice $value
     * @return int
     */
    public static function FromPosixMadviseAdvice($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\PosixMadviseAdvice
     */
    public static function ToPosixMadviseAdvice($value) {}

    /**
     * @param \Mono\Unix\Native\SealType $value
     * @return int
     */
    public static function FromSealType($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\SealType
     */
    public static function ToSealType($value) {}

    /**
     * @param \Mono\Unix\Native\SeekFlags $value
     * @return int
     */
    public static function FromSeekFlags($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\SeekFlags
     */
    public static function ToSeekFlags($value) {}

    /**
     * @param \Mono\Unix\Native\ShutdownOption $value
     * @return int
     */
    public static function FromShutdownOption($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\ShutdownOption
     */
    public static function ToShutdownOption($value) {}

    /**
     * @param \Mono\Unix\Native\Signum $value
     * @return int
     */
    public static function FromSignum($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\Signum
     */
    public static function ToSignum($value) {}

    /**
     * @param \Mono\Unix\Native\SysconfName $value
     * @return int
     */
    public static function FromSysconfName($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\SysconfName
     */
    public static function ToSysconfName($value) {}

    /**
     * @param \Mono\Unix\Native\SyslogFacility $value
     * @return int
     */
    public static function FromSyslogFacility($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\SyslogFacility
     */
    public static function ToSyslogFacility($value) {}

    /**
     * @param \Mono\Unix\Native\SyslogLevel $value
     * @return int
     */
    public static function FromSyslogLevel($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\SyslogLevel
     */
    public static function ToSyslogLevel($value) {}

    /**
     * @param \Mono\Unix\Native\SyslogOptions $value
     * @return int
     */
    public static function FromSyslogOptions($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\SyslogOptions
     */
    public static function ToSyslogOptions($value) {}

    /**
     * @param \Mono\Unix\Native\UnixAddressFamily $value
     * @return int
     */
    public static function FromUnixAddressFamily($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\UnixAddressFamily
     */
    public static function ToUnixAddressFamily($value) {}

    /**
     * @param \Mono\Unix\Native\UnixSocketControlMessage $value
     * @return int
     */
    public static function FromUnixSocketControlMessage($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\UnixSocketControlMessage
     */
    public static function ToUnixSocketControlMessage($value) {}

    /**
     * @param \Mono\Unix\Native\UnixSocketFlags $value
     * @return int
     */
    public static function FromUnixSocketFlags($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\UnixSocketFlags
     */
    public static function ToUnixSocketFlags($value) {}

    /**
     * @param \Mono\Unix\Native\UnixSocketOptionName $value
     * @return int
     */
    public static function FromUnixSocketOptionName($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\UnixSocketOptionName
     */
    public static function ToUnixSocketOptionName($value) {}

    /**
     * @param \Mono\Unix\Native\UnixSocketProtocol $value
     * @return int
     */
    public static function FromUnixSocketProtocol($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\UnixSocketProtocol
     */
    public static function ToUnixSocketProtocol($value) {}

    /**
     * @param \Mono\Unix\Native\UnixSocketType $value
     * @return int
     */
    public static function FromUnixSocketType($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\UnixSocketType
     */
    public static function ToUnixSocketType($value) {}

    /**
     * @param \Mono\Unix\Native\WaitOptions $value
     * @return int
     */
    public static function FromWaitOptions($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\WaitOptions
     */
    public static function ToWaitOptions($value) {}

    /**
     * @param \Mono\Unix\Native\XattrFlags $value
     * @return int
     */
    public static function FromXattrFlags($value) {}

    /**
     * @param int $value
     * @return \Mono\Unix\Native\XattrFlags
     */
    public static function ToXattrFlags($value) {}

}
