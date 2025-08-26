<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.UnixFileInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class UnixFileInfo extends \Mono\Unix\UnixFileSystemInfo
{
    /**
     * @var string
     */
    public $Name;

    /**
     * @var string
     */
    public $DirectoryName;

    /**
     * @var \Mono\Unix\UnixDirectoryInfo
     */
    public $Directory;

    /**
     * @method \Mono\Unix\UnixStream Create(\Mono\Unix\Native\FilePermissions $mode)
     * @method \Mono\Unix\UnixStream Create(\Mono\Unix\FileAccessPermissions $mode)
     * @method \Mono\Unix\UnixStream Open(\Mono\Unix\Native\OpenFlags $flags, \Mono\Unix\Native\FilePermissions $mode)
     * @method \Mono\Unix\UnixStream Open(\System\IO\FileMode $mode)
     * @method \Mono\Unix\UnixStream Open(\System\IO\FileMode $mode, \System\IO\FileAccess $access)
     * @method \Mono\Unix\UnixStream Open(\System\IO\FileMode $mode, \System\IO\FileAccess $access, \Mono\Unix\Native\FilePermissions $perms)
     */
    /**
     * @return void
     */
    public function Delete() {}

    /**
     * @return \Mono\Unix\UnixStream
     */
    public function Create() {}

    /**
     * @param \Mono\Unix\Native\OpenFlags $flags
     * @return \Mono\Unix\UnixStream
     */
    public function Open($flags) {}

    /**
     * @return \Mono\Unix\UnixStream
     */
    public function OpenRead() {}

    /**
     * @return \Mono\Unix\UnixStream
     */
    public function OpenWrite() {}

}
