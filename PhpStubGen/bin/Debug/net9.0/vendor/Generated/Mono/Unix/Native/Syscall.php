<?php
declare(strict_types=1);

namespace Mono\Unix\Native;

/**
 * Stub generated from .NET type Mono.Unix.Native.Syscall
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Syscall extends \Mono\Unix\Native\Stdlib
{
    /**
     * @method int setxattr(string $path, string $name, array $value, int $size, \Mono\Unix\Native\XattrFlags $flags)
     * @method int setxattr(string $path, string $name, array $value, int $size)
     * @method int setxattr(string $path, string $name, array $value, \Mono\Unix\Native\XattrFlags $flags)
     * @method int lsetxattr(string $path, string $name, array $value, int $size, \Mono\Unix\Native\XattrFlags $flags)
     * @method int lsetxattr(string $path, string $name, array $value, int $size)
     * @method int lsetxattr(string $path, string $name, array $value, \Mono\Unix\Native\XattrFlags $flags)
     * @method int fsetxattr(int $fd, string $name, array $value, int $size, \Mono\Unix\Native\XattrFlags $flags)
     * @method int fsetxattr(int $fd, string $name, array $value, int $size)
     * @method int fsetxattr(int $fd, string $name, array $value, \Mono\Unix\Native\XattrFlags $flags)
     * @method int getxattr(string $path, string $name, array $value, int $size)
     * @method int lgetxattr(string $path, string $name, array $value, int $size)
     * @method int fgetxattr(int $fd, string $name, array $value, int $size)
     * @method int fcntl(int $fd, \Mono\Unix\Native\FcntlCommand $cmd, int $arg)
     * @method int fcntl(int $fd, \Mono\Unix\Native\FcntlCommand $cmd, int $arg)
     * @method int fcntl(int $fd, \Mono\Unix\Native\FcntlCommand $cmd, \System\IntPtr $ptr)
     * @method int fcntl(int $fd, \Mono\Unix\Native\FcntlCommand $cmd, \Mono\Unix\Native\DirectoryNotifyFlags $arg)
     * @method int fcntl(int $fd, \Mono\Unix\Native\FcntlCommand $cmd, \Mono\Unix\Native\SealType $arg)
     * @method int open(string $pathname, \Mono\Unix\Native\OpenFlags $flags, \Mono\Unix\Native\FilePermissions $mode)
     * @method int openat(int $dirfd, string $pathname, \Mono\Unix\Native\OpenFlags $flags, \Mono\Unix\Native\FilePermissions $mode)
     * @method array getgrouplist(\Mono\Unix\Native\Passwd $user)
     * @method int setgroups(int $size, array $list)
     * @method int strerror_r(\Mono\Unix\Native\Errno $errnum, \System\Text\StringBuilder $buf, int $n)
     * @method int epoll_create(\Mono\Unix\Native\EpollFlags $flags)
     * @method int poll(array $fds, int $nfds, int $timeout)
     * @method int syslog(\Mono\Unix\Native\SyslogFacility $facility, \Mono\Unix\Native\SyslogLevel $level, string $message)
     * @method int chown(string $path, int $owner, int $group)
     * @method int fchown(int $fd, int $owner, int $group)
     * @method int lchown(string $path, int $owner, int $group)
     * @method \System\IntPtr getcwd(\System\Text\StringBuilder $buf, int $size)
     * @method int fpathconf(int $filedes, \Mono\Unix\Native\PathconfName $name, \Mono\Unix\Native\Errno $defaultError)
     * @method int pathconf(string $path, \Mono\Unix\Native\PathconfName $name, \Mono\Unix\Native\Errno $defaultError)
     * @method int sysconf(\Mono\Unix\Native\SysconfName $name, \Mono\Unix\Native\Errno $defaultError)
     * @method int getgroups(int $size, array $list)
     * @method int ttyname_r(int $fd, \System\Text\StringBuilder $buf, int $buflen)
     * @method int readlink(string $path, \System\Text\StringBuilder $buf, int $bufsiz)
     * @method int readlink(string $path, array $buf)
     * @method int getlogin_r(\System\Text\StringBuilder $name, int $bufsize)
     * @method int gethostname(\System\Text\StringBuilder $name, int $len)
     * @method int sethostname(string $name, int $len)
     * @method int getdomainname(\System\Text\StringBuilder $name, int $len)
     * @method int setdomainname(string $name, int $len)
     * @method int fchownat(int $dirfd, string $pathname, int $owner, int $group, \Mono\Unix\Native\AtFlags $flags)
     * @method int readlinkat(int $dirfd, string $pathname, \System\Text\StringBuilder $buf, int $bufsiz)
     * @method int readlinkat(int $dirfd, string $pathname, array $buf)
     * @method int socket(\Mono\Unix\Native\UnixAddressFamily $domain, \Mono\Unix\Native\UnixSocketType $type, \Mono\Unix\Native\UnixSocketFlags $flags, \Mono\Unix\Native\UnixSocketProtocol $protocol)
     * @method int setsockopt(int $socket, \Mono\Unix\Native\UnixSocketProtocol $level, \Mono\Unix\Native\UnixSocketOptionName $option_name, \System\IntPtr $option_value, int $option_len)
     * @method int setsockopt(int $socket, \Mono\Unix\Native\UnixSocketProtocol $level, \Mono\Unix\Native\UnixSocketOptionName $option_name, array $option_value, int $option_len)
     * @method int setsockopt(int $socket, \Mono\Unix\Native\UnixSocketProtocol $level, \Mono\Unix\Native\UnixSocketOptionName $option_name, \Mono\Unix\Native\Timeval $option_value)
     * @method int setsockopt(int $socket, \Mono\Unix\Native\UnixSocketProtocol $level, \Mono\Unix\Native\UnixSocketOptionName $option_name, \Mono\Unix\Native\Linger $option_value)
     * @method int recv(int $socket, array $buffer, int $length, \Mono\Unix\Native\MessageFlags $flags)
     * @method int send(int $socket, array $message, int $length, \Mono\Unix\Native\MessageFlags $flags)
     * @method int recvfrom(int $socket, array $buffer, int $length, \Mono\Unix\Native\MessageFlags $flags, \Mono\Unix\Native\Sockaddr $address)
     * @method int sendto(int $socket, array $message, int $length, \Mono\Unix\Native\MessageFlags $flags, \Mono\Unix\Native\Sockaddr $address)
     */
    /**
     * @param string $path
     * @param string $name
     * @param array $value
     * @return int
     */
    public static function setxattr($path, $name, $value) {}

    /**
     * @param string $path
     * @param string $name
     * @param array $value
     * @return int
     */
    public static function lsetxattr($path, $name, $value) {}

    /**
     * @param int $fd
     * @param string $name
     * @param array $value
     * @return int
     */
    public static function fsetxattr($fd, $name, $value) {}

    /**
     * @param string $path
     * @param string $name
     * @param array $value
     * @return int
     */
    public static function getxattr($path, $name, $value) {}

    /**
     * @param string $path
     * @param string $name
     * @param array $value
     * @return int
     */
    public static function lgetxattr($path, $name, $value) {}

    /**
     * @param int $fd
     * @param string $name
     * @param array $value
     * @return int
     */
    public static function fgetxattr($fd, $name, $value) {}

    /**
     * @param string $path
     * @param array $list
     * @param int $size
     * @return int
     */
    public static function listxattr($path, $list, $size) {}

    /**
     * @param string $path
     * @param array $list
     * @param int $size
     * @return int
     */
    public static function llistxattr($path, $list, $size) {}

    /**
     * @param int $fd
     * @param array $list
     * @param int $size
     * @return int
     */
    public static function flistxattr($fd, $list, $size) {}

    /**
     * @param string $path
     * @param string $name
     * @return int
     */
    public static function removexattr($path, $name) {}

    /**
     * @param string $path
     * @param string $name
     * @return int
     */
    public static function lremovexattr($path, $name) {}

    /**
     * @param int $fd
     * @param string $name
     * @return int
     */
    public static function fremovexattr($fd, $name) {}

    /**
     * @param string $name
     * @return \System\IntPtr
     */
    public static function opendir($name) {}

    /**
     * @param \System\IntPtr $dir
     * @return int
     */
    public static function closedir($dir) {}

    /**
     * @param \System\IntPtr $dir
     * @param int $offset
     * @return int
     */
    public static function seekdir($dir, $offset) {}

    /**
     * @param \System\IntPtr $dir
     * @return int
     */
    public static function telldir($dir) {}

    /**
     * @param \System\IntPtr $dir
     * @return int
     */
    public static function rewinddir($dir) {}

    /**
     * @param \System\IntPtr $dir
     * @return \Mono\Unix\Native\Dirent
     */
    public static function readdir($dir) {}

    /**
     * @param \System\IntPtr $dir
     * @return int
     */
    public static function dirfd($dir) {}

    /**
     * @param int $fd
     * @return \System\IntPtr
     */
    public static function fdopendir($fd) {}

    /**
     * @param int $fd
     * @param \Mono\Unix\Native\FcntlCommand $cmd
     * @return int
     */
    public static function fcntl($fd, $cmd) {}

    /**
     * @param string $pathname
     * @param \Mono\Unix\Native\OpenFlags $flags
     * @return int
     */
    public static function open($pathname, $flags) {}

    /**
     * @param string $pathname
     * @param \Mono\Unix\Native\FilePermissions $mode
     * @return int
     */
    public static function creat($pathname, $mode) {}

    /**
     * @param int $fd
     * @param int $offset
     * @param int $len
     * @param \Mono\Unix\Native\PosixFadviseAdvice $advice
     * @return int
     */
    public static function posix_fadvise($fd, $offset, $len, $advice) {}

    /**
     * @param int $fd
     * @param int $offset
     * @param int $len
     * @return int
     */
    public static function posix_fallocate($fd, $offset, $len) {}

    /**
     * @param int $dirfd
     * @param string $pathname
     * @param \Mono\Unix\Native\OpenFlags $flags
     * @return int
     */
    public static function openat($dirfd, $pathname, $flags) {}

    /**
     * @return int
     */
    public static function endfsent() {}

    /**
     * @return \Mono\Unix\Native\Fstab
     */
    public static function getfsent() {}

    /**
     * @param string $mount_point
     * @return \Mono\Unix\Native\Fstab
     */
    public static function getfsfile($mount_point) {}

    /**
     * @param string $special_file
     * @return \Mono\Unix\Native\Fstab
     */
    public static function getfsspec($special_file) {}

    /**
     * @return int
     */
    public static function setfsent() {}

    /**
     * @param string $username
     * @return array
     */
    public static function getgrouplist($username) {}

    /**
     * @param array $list
     * @return int
     */
    public static function setgroups($list) {}

    /**
     * @param string $name
     * @return \Mono\Unix\Native\Group
     */
    public static function getgrnam($name) {}

    /**
     * @param int $uid
     * @return \Mono\Unix\Native\Group
     */
    public static function getgrgid($uid) {}

    /**
     * @return \Mono\Unix\Native\Group
     */
    public static function getgrent() {}

    /**
     * @return int
     */
    public static function setgrent() {}

    /**
     * @return int
     */
    public static function endgrent() {}

    /**
     * @param \System\IntPtr $stream
     * @return \Mono\Unix\Native\Group
     */
    public static function fgetgrent($stream) {}

    /**
     * @param string $name
     * @return \Mono\Unix\Native\Passwd
     */
    public static function getpwnam($name) {}

    /**
     * @param int $uid
     * @return \Mono\Unix\Native\Passwd
     */
    public static function getpwuid($uid) {}

    /**
     * @return \Mono\Unix\Native\Passwd
     */
    public static function getpwent() {}

    /**
     * @return int
     */
    public static function setpwent() {}

    /**
     * @return int
     */
    public static function endpwent() {}

    /**
     * @param \System\IntPtr $stream
     * @return \Mono\Unix\Native\Passwd
     */
    public static function fgetpwent($stream) {}

    /**
     * @param \Mono\Unix\Native\Signum $sig
     * @param string $s
     * @return int
     */
    public static function psignal($sig, $s) {}

    /**
     * @param int $pid
     * @param \Mono\Unix\Native\Signum $sig
     * @return int
     */
    public static function kill($pid, $sig) {}

    /**
     * @param \Mono\Unix\Native\Signum $sig
     * @return string
     */
    public static function strsignal($sig) {}

    /**
     * @param \System\Text\StringBuilder $string
     * @return string
     */
    public static function cuserid($string) {}

    /**
     * @param int $olddirfd
     * @param string $oldpath
     * @param int $newdirfd
     * @param string $newpath
     * @return int
     */
    public static function renameat($olddirfd, $oldpath, $newdirfd, $newpath) {}

    /**
     * @param \System\Text\StringBuilder $template
     * @return int
     */
    public static function mkstemp($template) {}

    /**
     * @param \System\Text\StringBuilder $template
     * @return \System\Text\StringBuilder
     */
    public static function mkdtemp($template) {}

    /**
     * @return int
     */
    public static function ttyslot() {}

    /**
     * @param string $key
     * @return int
     */
    public static function setkey($key) {}

    /**
     * @param \Mono\Unix\Native\Errno $errnum
     * @param \System\Text\StringBuilder $buf
     * @return int
     */
    public static function strerror_r($errnum, $buf) {}

    /**
     * @param int $size
     * @return int
     */
    public static function epoll_create($size) {}

    /**
     * @param int $epfd
     * @param \Mono\Unix\Native\EpollOp $op
     * @param int $fd
     * @param \Mono\Unix\Native\EpollEvents $events
     * @return int
     */
    public static function epoll_ctl($epfd, $op, $fd, $events) {}

    /**
     * @param int $epfd
     * @param array $events
     * @param int $max_events
     * @param int $timeout
     * @return int
     */
    public static function epoll_wait($epfd, $events, $max_events, $timeout) {}

    /**
     * @param \System\IntPtr $addr
     * @param int $len
     * @param \Mono\Unix\Native\PosixMadviseAdvice $advice
     * @return int
     */
    public static function posix_madvise($addr, $len, $advice) {}

    /**
     * @param \System\IntPtr $start
     * @param int $length
     * @param \Mono\Unix\Native\MmapProts $prot
     * @param \Mono\Unix\Native\MmapFlags $flags
     * @param int $fd
     * @param int $offset
     * @return \System\IntPtr
     */
    public static function mmap($start, $length, $prot, $flags, $fd, $offset) {}

    /**
     * @param \System\IntPtr $start
     * @param int $length
     * @return int
     */
    public static function munmap($start, $length) {}

    /**
     * @param \System\IntPtr $start
     * @param int $len
     * @param \Mono\Unix\Native\MmapProts $prot
     * @return int
     */
    public static function mprotect($start, $len, $prot) {}

    /**
     * @param \System\IntPtr $start
     * @param int $len
     * @param \Mono\Unix\Native\MsyncFlags $flags
     * @return int
     */
    public static function msync($start, $len, $flags) {}

    /**
     * @param \System\IntPtr $start
     * @param int $len
     * @return int
     */
    public static function mlock($start, $len) {}

    /**
     * @param \System\IntPtr $start
     * @param int $len
     * @return int
     */
    public static function munlock($start, $len) {}

    /**
     * @param \Mono\Unix\Native\MlockallFlags $flags
     * @return int
     */
    public static function mlockall($flags) {}

    /**
     * @return int
     */
    public static function munlockall() {}

    /**
     * @param \System\IntPtr $old_address
     * @param int $old_size
     * @param int $new_size
     * @param \Mono\Unix\Native\MremapFlags $flags
     * @return \System\IntPtr
     */
    public static function mremap($old_address, $old_size, $new_size, $flags) {}

    /**
     * @param \System\IntPtr $start
     * @param int $length
     * @param array $vec
     * @return int
     */
    public static function mincore($start, $length, $vec) {}

    /**
     * @param \System\IntPtr $start
     * @param int $size
     * @param \Mono\Unix\Native\MmapProts $prot
     * @param int $pgoff
     * @param \Mono\Unix\Native\MmapFlags $flags
     * @return int
     */
    public static function remap_file_pages($start, $size, $prot, $pgoff, $flags) {}

    /**
     * @param string $name
     * @param \Mono\Unix\Native\MemfdFlags $flags
     * @return int
     */
    public static function memfd_create($name, $flags) {}

    /**
     * @param array $fds
     * @param int $timeout
     * @return int
     */
    public static function poll($fds, $timeout) {}

    /**
     * @param string $path
     * @param \Mono\Unix\Native\FilePermissions $mode
     * @return int
     */
    public static function chmod($path, $mode) {}

    /**
     * @param int $filedes
     * @param \Mono\Unix\Native\FilePermissions $mode
     * @return int
     */
    public static function fchmod($filedes, $mode) {}

    /**
     * @param \Mono\Unix\Native\FilePermissions $mask
     * @return \Mono\Unix\Native\FilePermissions
     */
    public static function umask($mask) {}

    /**
     * @param string $oldpath
     * @param \Mono\Unix\Native\FilePermissions $mode
     * @return int
     */
    public static function mkdir($oldpath, $mode) {}

    /**
     * @param string $pathname
     * @param \Mono\Unix\Native\FilePermissions $mode
     * @param int $dev
     * @return int
     */
    public static function mknod($pathname, $mode, $dev) {}

    /**
     * @param string $pathname
     * @param \Mono\Unix\Native\FilePermissions $mode
     * @return int
     */
    public static function mkfifo($pathname, $mode) {}

    /**
     * @param int $dirfd
     * @param string $pathname
     * @param \Mono\Unix\Native\FilePermissions $mode
     * @param \Mono\Unix\Native\AtFlags $flags
     * @return int
     */
    public static function fchmodat($dirfd, $pathname, $mode, $flags) {}

    /**
     * @param int $fd
     * @param array $times
     * @return int
     */
    public static function futimens($fd, $times) {}

    /**
     * @param int $dirfd
     * @param string $pathname
     * @param array $times
     * @param \Mono\Unix\Native\AtFlags $flags
     * @return int
     */
    public static function utimensat($dirfd, $pathname, $times, $flags) {}

    /**
     * @param int $dirfd
     * @param string $oldpath
     * @param \Mono\Unix\Native\FilePermissions $mode
     * @return int
     */
    public static function mkdirat($dirfd, $oldpath, $mode) {}

    /**
     * @param int $dirfd
     * @param string $pathname
     * @param \Mono\Unix\Native\FilePermissions $mode
     * @param int $dev
     * @return int
     */
    public static function mknodat($dirfd, $pathname, $mode, $dev) {}

    /**
     * @param int $dirfd
     * @param string $pathname
     * @param \Mono\Unix\Native\FilePermissions $mode
     * @return int
     */
    public static function mkfifoat($dirfd, $pathname, $mode) {}

    /**
     * @param string $filename
     * @param array $tvp
     * @return int
     */
    public static function utimes($filename, $tvp) {}

    /**
     * @param string $filename
     * @param array $tvp
     * @return int
     */
    public static function lutimes($filename, $tvp) {}

    /**
     * @param int $fd
     * @param array $tvp
     * @return int
     */
    public static function futimes($fd, $tvp) {}

    /**
     * @param int $status
     * @return bool
     */
    public static function WIFEXITED($status) {}

    /**
     * @param int $status
     * @return int
     */
    public static function WEXITSTATUS($status) {}

    /**
     * @param int $status
     * @return bool
     */
    public static function WIFSIGNALED($status) {}

    /**
     * @param int $status
     * @return \Mono\Unix\Native\Signum
     */
    public static function WTERMSIG($status) {}

    /**
     * @param int $status
     * @return bool
     */
    public static function WIFSTOPPED($status) {}

    /**
     * @param int $status
     * @return \Mono\Unix\Native\Signum
     */
    public static function WSTOPSIG($status) {}

    /**
     * @param \System\IntPtr $ident
     * @param \Mono\Unix\Native\SyslogOptions $option
     * @param \Mono\Unix\Native\SyslogFacility $defaultFacility
     * @return int
     */
    public static function openlog($ident, $option, $defaultFacility) {}

    /**
     * @param \Mono\Unix\Native\SyslogLevel $level
     * @param string $message
     * @return int
     */
    public static function syslog($level, $message) {}

    /**
     * @return int
     */
    public static function closelog() {}

    /**
     * @param \Mono\Unix\Native\SyslogLevel $mask
     * @return int
     */
    public static function setlogmask($mask) {}

    /**
     * @param string $pathname
     * @param \Mono\Unix\Native\AccessModes $mode
     * @return int
     */
    public static function access($pathname, $mode) {}

    /**
     * @param int $fd
     * @param int $offset
     * @param \Mono\Unix\Native\SeekFlags $whence
     * @return int
     */
    public static function lseek($fd, $offset, $whence) {}

    /**
     * @param int $fd
     * @return int
     */
    public static function close($fd) {}

    /**
     * @param int $fd
     * @param \System\IntPtr $buf
     * @param int $count
     * @return int
     */
    public static function read($fd, $buf, $count) {}

    /**
     * @param int $fd
     * @param \System\IntPtr $buf
     * @param int $count
     * @return int
     */
    public static function write($fd, $buf, $count) {}

    /**
     * @param int $fd
     * @param \System\IntPtr $buf
     * @param int $count
     * @param int $offset
     * @return int
     */
    public static function pread($fd, $buf, $count, $offset) {}

    /**
     * @param int $fd
     * @param \System\IntPtr $buf
     * @param int $count
     * @param int $offset
     * @return int
     */
    public static function pwrite($fd, $buf, $count, $offset) {}

    /**
     * @param array $filedes
     * @return int
     */
    public static function pipe($filedes) {}

    /**
     * @param int $seconds
     * @return int
     */
    public static function alarm($seconds) {}

    /**
     * @param int $seconds
     * @return int
     */
    public static function sleep($seconds) {}

    /**
     * @param int $usecs
     * @param int $interval
     * @return int
     */
    public static function ualarm($usecs, $interval) {}

    /**
     * @return int
     */
    public static function pause() {}

    /**
     * @param string $path
     * @param int $owner
     * @param int $group
     * @return int
     */
    public static function chown($path, $owner, $group) {}

    /**
     * @param int $fd
     * @param int $owner
     * @param int $group
     * @return int
     */
    public static function fchown($fd, $owner, $group) {}

    /**
     * @param string $path
     * @param int $owner
     * @param int $group
     * @return int
     */
    public static function lchown($path, $owner, $group) {}

    /**
     * @param string $path
     * @return int
     */
    public static function chdir($path) {}

    /**
     * @param int $fd
     * @return int
     */
    public static function fchdir($fd) {}

    /**
     * @param \System\Text\StringBuilder $buf
     * @return \System\Text\StringBuilder
     */
    public static function getcwd($buf) {}

    /**
     * @param int $fd
     * @return int
     */
    public static function dup($fd) {}

    /**
     * @param int $fd
     * @param int $fd2
     * @return int
     */
    public static function dup2($fd, $fd2) {}

    /**
     * @param string $path
     * @param array $argv
     * @param array $envp
     * @return int
     */
    public static function execve($path, $argv, $envp) {}

    /**
     * @param int $fd
     * @param array $argv
     * @param array $envp
     * @return int
     */
    public static function fexecve($fd, $argv, $envp) {}

    /**
     * @param string $path
     * @param array $argv
     * @return int
     */
    public static function execv($path, $argv) {}

    /**
     * @param string $path
     * @param array $argv
     * @return int
     */
    public static function execvp($path, $argv) {}

    /**
     * @param int $inc
     * @return int
     */
    public static function nice($inc) {}

    /**
     * @param int $status
     * @return int
     */
    public static function _exit($status) {}

    /**
     * @param int $filedes
     * @param \Mono\Unix\Native\PathconfName $name
     * @return int
     */
    public static function fpathconf($filedes, $name) {}

    /**
     * @param string $path
     * @param \Mono\Unix\Native\PathconfName $name
     * @return int
     */
    public static function pathconf($path, $name) {}

    /**
     * @param \Mono\Unix\Native\SysconfName $name
     * @return int
     */
    public static function sysconf($name) {}

    /**
     * @param \Mono\Unix\Native\ConfstrName $name
     * @param \System\Text\StringBuilder $buf
     * @param int $len
     * @return int
     */
    public static function confstr($name, $buf, $len) {}

    /**
     * @return int
     */
    public static function getpid() {}

    /**
     * @return int
     */
    public static function getppid() {}

    /**
     * @param int $pid
     * @param int $pgid
     * @return int
     */
    public static function setpgid($pid, $pgid) {}

    /**
     * @param int $pid
     * @return int
     */
    public static function getpgid($pid) {}

    /**
     * @return int
     */
    public static function setpgrp() {}

    /**
     * @return int
     */
    public static function getpgrp() {}

    /**
     * @return int
     */
    public static function setsid() {}

    /**
     * @param int $pid
     * @return int
     */
    public static function getsid($pid) {}

    /**
     * @return int
     */
    public static function getuid() {}

    /**
     * @return int
     */
    public static function geteuid() {}

    /**
     * @return int
     */
    public static function getgid() {}

    /**
     * @return int
     */
    public static function getegid() {}

    /**
     * @param array $list
     * @return int
     */
    public static function getgroups($list) {}

    /**
     * @param int $uid
     * @return int
     */
    public static function setuid($uid) {}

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
     * @param int $euid
     * @return int
     */
    public static function seteuid($euid) {}

    /**
     * @param int $uid
     * @return int
     */
    public static function setegid($uid) {}

    /**
     * @param int $gid
     * @return int
     */
    public static function setgid($gid) {}

    /**
     * @param int $ruid
     * @param int $euid
     * @param int $suid
     * @return int
     */
    public static function setresuid($ruid, $euid, $suid) {}

    /**
     * @param int $rgid
     * @param int $egid
     * @param int $sgid
     * @return int
     */
    public static function setresgid($rgid, $egid, $sgid) {}

    /**
     * @param int $fd
     * @return string
     */
    public static function ttyname($fd) {}

    /**
     * @param int $fd
     * @param \System\Text\StringBuilder $buf
     * @return int
     */
    public static function ttyname_r($fd, $buf) {}

    /**
     * @param int $fd
     * @return bool
     */
    public static function isatty($fd) {}

    /**
     * @param string $oldpath
     * @param string $newpath
     * @return int
     */
    public static function link($oldpath, $newpath) {}

    /**
     * @param string $oldpath
     * @param string $newpath
     * @return int
     */
    public static function symlink($oldpath, $newpath) {}

    /**
     * @param string $path
     * @param \System\Text\StringBuilder $buf
     * @return int
     */
    public static function readlink($path, $buf) {}

    /**
     * @param string $pathname
     * @return int
     */
    public static function unlink($pathname) {}

    /**
     * @param string $pathname
     * @return int
     */
    public static function rmdir($pathname) {}

    /**
     * @param int $fd
     * @return int
     */
    public static function tcgetpgrp($fd) {}

    /**
     * @param int $fd
     * @param int $pgrp
     * @return int
     */
    public static function tcsetpgrp($fd, $pgrp) {}

    /**
     * @return string
     */
    public static function getlogin() {}

    /**
     * @param \System\Text\StringBuilder $name
     * @return int
     */
    public static function getlogin_r($name) {}

    /**
     * @param string $name
     * @return int
     */
    public static function setlogin($name) {}

    /**
     * @param \System\Text\StringBuilder $name
     * @return int
     */
    public static function gethostname($name) {}

    /**
     * @param string $name
     * @return int
     */
    public static function sethostname($name) {}

    /**
     * @return int
     */
    public static function gethostid() {}

    /**
     * @param int $hostid
     * @return int
     */
    public static function sethostid($hostid) {}

    /**
     * @param \System\Text\StringBuilder $name
     * @return int
     */
    public static function getdomainname($name) {}

    /**
     * @param string $name
     * @return int
     */
    public static function setdomainname($name) {}

    /**
     * @return int
     */
    public static function vhangup() {}

    /**
     * @param string $file
     * @return int
     */
    public static function revoke($file) {}

    /**
     * @param string $filename
     * @return int
     */
    public static function acct($filename) {}

    /**
     * @return string
     */
    public static function getusershell() {}

    /**
     * @return int
     */
    public static function setusershell() {}

    /**
     * @return int
     */
    public static function endusershell() {}

    /**
     * @param string $path
     * @return int
     */
    public static function chroot($path) {}

    /**
     * @param int $fd
     * @return int
     */
    public static function fsync($fd) {}

    /**
     * @param int $fd
     * @return int
     */
    public static function fdatasync($fd) {}

    /**
     * @return int
     */
    public static function sync() {}

    /**
     * @return int
     */
    public static function getpagesize() {}

    /**
     * @param string $path
     * @param int $length
     * @return int
     */
    public static function truncate($path, $length) {}

    /**
     * @param int $fd
     * @param int $length
     * @return int
     */
    public static function ftruncate($fd, $length) {}

    /**
     * @return int
     */
    public static function getdtablesize() {}

    /**
     * @param \System\IntPtr $end_data_segment
     * @return int
     */
    public static function brk($end_data_segment) {}

    /**
     * @param \System\IntPtr $increment
     * @return \System\IntPtr
     */
    public static function sbrk($increment) {}

    /**
     * @param int $fd
     * @param \Mono\Unix\Native\LockfCommand $cmd
     * @param int $len
     * @return int
     */
    public static function lockf($fd, $cmd, $len) {}

    /**
     * @param string $key
     * @param string $salt
     * @return string
     */
    public static function crypt($key, $salt) {}

    /**
     * @param array $block
     * @param bool $decode
     * @return int
     */
    public static function encrypt($block, $decode) {}

    /**
     * @param \System\IntPtr $from
     * @param \System\IntPtr $to
     * @param int $n
     * @return int
     */
    public static function swab($from, $to, $n) {}

    /**
     * @param int $dirfd
     * @param string $pathname
     * @param \Mono\Unix\Native\AccessModes $mode
     * @param \Mono\Unix\Native\AtFlags $flags
     * @return int
     */
    public static function faccessat($dirfd, $pathname, $mode, $flags) {}

    /**
     * @param int $dirfd
     * @param string $pathname
     * @param int $owner
     * @param int $group
     * @param \Mono\Unix\Native\AtFlags $flags
     * @return int
     */
    public static function fchownat($dirfd, $pathname, $owner, $group, $flags) {}

    /**
     * @param int $olddirfd
     * @param string $oldpath
     * @param int $newdirfd
     * @param string $newpath
     * @param \Mono\Unix\Native\AtFlags $flags
     * @return int
     */
    public static function linkat($olddirfd, $oldpath, $newdirfd, $newpath, $flags) {}

    /**
     * @param int $dirfd
     * @param string $pathname
     * @param \System\Text\StringBuilder $buf
     * @return int
     */
    public static function readlinkat($dirfd, $pathname, $buf) {}

    /**
     * @param string $oldpath
     * @param int $dirfd
     * @param string $newpath
     * @return int
     */
    public static function symlinkat($oldpath, $dirfd, $newpath) {}

    /**
     * @param int $dirfd
     * @param string $pathname
     * @param \Mono\Unix\Native\AtFlags $flags
     * @return int
     */
    public static function unlinkat($dirfd, $pathname, $flags) {}

    /**
     * @param string $filename
     * @return int
     */
    public static function utime($filename) {}

    /**
     * @param int $fd
     * @param array $iov
     * @return int
     */
    public static function readv($fd, $iov) {}

    /**
     * @param int $fd
     * @param array $iov
     * @return int
     */
    public static function writev($fd, $iov) {}

    /**
     * @param int $fd
     * @param array $iov
     * @param int $offset
     * @return int
     */
    public static function preadv($fd, $iov, $offset) {}

    /**
     * @param int $fd
     * @param array $iov
     * @param int $offset
     * @return int
     */
    public static function pwritev($fd, $iov, $offset) {}

    /**
     * @param int $hostlong
     * @return int
     */
    public static function htonl($hostlong) {}

    /**
     * @param int $hostshort
     * @return int
     */
    public static function htons($hostshort) {}

    /**
     * @param int $netlong
     * @return int
     */
    public static function ntohl($netlong) {}

    /**
     * @param int $netshort
     * @return int
     */
    public static function ntohs($netshort) {}

    /**
     * @param \Mono\Unix\Native\UnixAddressFamily $domain
     * @param \Mono\Unix\Native\UnixSocketType $type
     * @param \Mono\Unix\Native\UnixSocketProtocol $protocol
     * @return int
     */
    public static function socket($domain, $type, $protocol) {}

    /**
     * @param int $socket
     * @return int
     */
    public static function sockatmark($socket) {}

    /**
     * @param int $socket
     * @param int $backlog
     * @return int
     */
    public static function listen($socket, $backlog) {}

    /**
     * @param int $socket
     * @param \Mono\Unix\Native\UnixSocketProtocol $level
     * @param \Mono\Unix\Native\UnixSocketOptionName $option_name
     * @param int $option_value
     * @return int
     */
    public static function setsockopt($socket, $level, $option_name, $option_value) {}

    /**
     * @param int $socket
     * @param \Mono\Unix\Native\ShutdownOption $how
     * @return int
     */
    public static function shutdown($socket, $how) {}

    /**
     * @param int $socket
     * @param \System\IntPtr $buffer
     * @param int $length
     * @param \Mono\Unix\Native\MessageFlags $flags
     * @return int
     */
    public static function recv($socket, $buffer, $length, $flags) {}

    /**
     * @param int $socket
     * @param \System\IntPtr $message
     * @param int $length
     * @param \Mono\Unix\Native\MessageFlags $flags
     * @return int
     */
    public static function send($socket, $message, $length, $flags) {}

    /**
     * @param int $socket
     * @param \Mono\Unix\Native\Sockaddr $address
     * @return int
     */
    public static function bind($socket, $address) {}

    /**
     * @param int $socket
     * @param \Mono\Unix\Native\Sockaddr $address
     * @return int
     */
    public static function connect($socket, $address) {}

    /**
     * @param int $socket
     * @param \Mono\Unix\Native\Sockaddr $address
     * @return int
     */
    public static function accept($socket, $address) {}

    /**
     * @param int $socket
     * @param \Mono\Unix\Native\Sockaddr $address
     * @param \Mono\Unix\Native\UnixSocketFlags $flags
     * @return int
     */
    public static function accept4($socket, $address, $flags) {}

    /**
     * @param int $socket
     * @param \Mono\Unix\Native\Sockaddr $address
     * @return int
     */
    public static function getpeername($socket, $address) {}

    /**
     * @param int $socket
     * @param \Mono\Unix\Native\Sockaddr $address
     * @return int
     */
    public static function getsockname($socket, $address) {}

    /**
     * @param int $socket
     * @param \System\IntPtr $buffer
     * @param int $length
     * @param \Mono\Unix\Native\MessageFlags $flags
     * @param \Mono\Unix\Native\Sockaddr $address
     * @return int
     */
    public static function recvfrom($socket, $buffer, $length, $flags, $address) {}

    /**
     * @param int $socket
     * @param \System\IntPtr $message
     * @param int $length
     * @param \Mono\Unix\Native\MessageFlags $flags
     * @param \Mono\Unix\Native\Sockaddr $address
     * @return int
     */
    public static function sendto($socket, $message, $length, $flags, $address) {}

    /**
     * @param int $socket
     * @param \Mono\Unix\Native\Msghdr $message
     * @param \Mono\Unix\Native\MessageFlags $flags
     * @return int
     */
    public static function recvmsg($socket, $message, $flags) {}

    /**
     * @param int $socket
     * @param \Mono\Unix\Native\Msghdr $message
     * @param \Mono\Unix\Native\MessageFlags $flags
     * @return int
     */
    public static function sendmsg($socket, $message, $flags) {}

    /**
     * @param \Mono\Unix\Native\Msghdr $msgh
     * @return int
     */
    public static function CMSG_FIRSTHDR($msgh) {}

    /**
     * @param \Mono\Unix\Native\Msghdr $msgh
     * @param int $cmsg
     * @return int
     */
    public static function CMSG_NXTHDR($msgh, $cmsg) {}

    /**
     * @param \Mono\Unix\Native\Msghdr $msgh
     * @param int $cmsg
     * @return int
     */
    public static function CMSG_DATA($msgh, $cmsg) {}

    /**
     * @param int $length
     * @return int
     */
    public static function CMSG_ALIGN($length) {}

    /**
     * @param int $length
     * @return int
     */
    public static function CMSG_SPACE($length) {}

    /**
     * @param int $length
     * @return int
     */
    public static function CMSG_LEN($length) {}

}
