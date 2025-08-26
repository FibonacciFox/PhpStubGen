<?php
declare(strict_types=1);

namespace Mono\Posix;

/**
 * Stub generated from .NET type Mono.Posix.Syscall
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Syscall
{
    /**
     * @method int open(string $pathname, \Mono\Posix\OpenFlags $flags, \Mono\Posix\FileMode $mode)
     */
    /**
     * @param int $status
     * @return int
     */
    public static function exit($status) {}

    /**
     * @return int
     */
    public static function fork() {}

    /**
     * @param string $pathname
     * @param \Mono\Posix\OpenFlags $flags
     * @return int
     */
    public static function open($pathname, $flags) {}

    /**
     * @param int $fileDescriptor
     * @return int
     */
    public static function close($fileDescriptor) {}

    /**
     * @param int $pid
     * @param \Mono\Posix\WaitOptions $options
     * @return int
     */
    public static function waitpid($pid, $options) {}

    /**
     * @param int $status
     * @return int
     */
    public static function WIFEXITED($status) {}

    /**
     * @param int $status
     * @return int
     */
    public static function WEXITSTATUS($status) {}

    /**
     * @param int $status
     * @return int
     */
    public static function WIFSIGNALED($status) {}

    /**
     * @param int $status
     * @return int
     */
    public static function WTERMSIG($status) {}

    /**
     * @param int $status
     * @return int
     */
    public static function WIFSTOPPED($status) {}

    /**
     * @param int $status
     * @return int
     */
    public static function WSTOPSIG($status) {}

    /**
     * @param string $pathname
     * @param \Mono\Posix\FileMode $flags
     * @return int
     */
    public static function creat($pathname, $flags) {}

    /**
     * @param string $oldPath
     * @param string $newPath
     * @return int
     */
    public static function link($oldPath, $newPath) {}

    /**
     * @param string $path
     * @return int
     */
    public static function unlink($path) {}

    /**
     * @param string $oldpath
     * @param string $newpath
     * @return int
     */
    public static function symlink($oldpath, $newpath) {}

    /**
     * @param string $path
     * @return int
     */
    public static function chdir($path) {}

    /**
     * @param string $path
     * @param \Mono\Posix\FileMode $mode
     * @return int
     */
    public static function chmod($path, $mode) {}

    /**
     * @param string $path
     * @param int $owner
     * @param int $group
     * @return int
     */
    public static function chown($path, $owner, $group) {}

    /**
     * @param string $path
     * @param int $owner
     * @param int $group
     * @return int
     */
    public static function lchown($path, $owner, $group) {}

    /**
     * @param int $fileDescriptor
     * @param int $offset
     * @param int $whence
     * @return int
     */
    public static function lseek($fileDescriptor, $offset, $whence) {}

    /**
     * @return int
     */
    public static function getpid() {}

    /**
     * @param int $uid
     * @return int
     */
    public static function setuid($uid) {}

    /**
     * @return int
     */
    public static function getuid() {}

    /**
     * @param int $seconds
     * @return int
     */
    public static function alarm($seconds) {}

    /**
     * @return int
     */
    public static function pause() {}

    /**
     * @param string $pathname
     * @param \Mono\Posix\AccessMode $mode
     * @return int
     */
    public static function access($pathname, $mode) {}

    /**
     * @param int $increment
     * @return int
     */
    public static function nice($increment) {}

    /**
     * @param string $pathname
     * @param \Mono\Posix\FileMode $mode
     * @return int
     */
    public static function mkdir($pathname, $mode) {}

    /**
     * @param string $path
     * @return int
     */
    public static function rmdir($path) {}

    /**
     * @param int $fileDescriptor
     * @return int
     */
    public static function dup($fileDescriptor) {}

    /**
     * @param int $gid
     * @return int
     */
    public static function setgid($gid) {}

    /**
     * @return int
     */
    public static function getgid() {}

    /**
     * @param int $signum
     * @param \Mono\Posix\Syscall\sighandler_t $handler
     * @return int
     */
    public static function signal($signum, $handler) {}

    /**
     * @return int
     */
    public static function geteuid() {}

    /**
     * @return int
     */
    public static function getegid() {}

    /**
     * @param int $pid
     * @param int $pgid
     * @return int
     */
    public static function setpgid($pid, $pgid) {}

    /**
     * @param int $umask
     * @return int
     */
    public static function umask($umask) {}

    /**
     * @param string $path
     * @return int
     */
    public static function chroot($path) {}

    /**
     * @param int $oldFileDescriptor
     * @param int $newFileDescriptor
     * @return int
     */
    public static function dup2($oldFileDescriptor, $newFileDescriptor) {}

    /**
     * @return int
     */
    public static function getppid() {}

    /**
     * @return int
     */
    public static function getpgrp() {}

    /**
     * @return int
     */
    public static function setsid() {}

    /**
     * @param int $ruid
     * @param int $euid
     * @return int
     */
    public static function setreuid($ruid, $euid) {}

    /**
     * @param int $rgid
     * @param int $egid
     * @return int
     */
    public static function setregid($rgid, $egid) {}

    /**
     * @param int $uid
     * @return string
     */
    public static function getusername($uid) {}

    /**
     * @param int $gid
     * @return string
     */
    public static function getgroupname($gid) {}

    /**
     * @return string
     */
    public static function GetHostName() {}

    /**
     * @return string
     */
    public static function gethostname() {}

    /**
     * @param int $desc
     * @return bool
     */
    public static function isatty($desc) {}

    /**
     * @param string $path
     * @return string
     */
    public static function readlink($path) {}

    /**
     * @param int $errnum
     * @return string
     */
    public static function strerror($errnum) {}

    /**
     * @param string $path
     * @return \System\IntPtr
     */
    public static function opendir($path) {}

    /**
     * @param \System\IntPtr $dir
     * @return int
     */
    public static function closedir($dir) {}

    /**
     * @param \System\IntPtr $dir
     * @return string
     */
    public static function readdir($dir) {}

}
