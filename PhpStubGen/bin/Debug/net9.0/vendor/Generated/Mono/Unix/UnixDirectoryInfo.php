<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.UnixDirectoryInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class UnixDirectoryInfo extends \Mono\Unix\UnixFileSystemInfo
{
    /**
     * @var string
     */
    public $Name;

    /**
     * @var \Mono\Unix\UnixDirectoryInfo
     */
    public $Parent;

    /**
     * @var \Mono\Unix\UnixDirectoryInfo
     */
    public $Root;

    /**
     * @method void Create(\Mono\Unix\Native\FilePermissions $mode)
     * @method void Create(\Mono\Unix\FileAccessPermissions $mode)
     * @method void Delete(bool $recursive)
     * @method array GetEntries(\System\Text\RegularExpressions\Regex $regex)
     * @method array GetEntries(string $regex)
     * @method array GetFileSystemEntries(\System\Text\RegularExpressions\Regex $regex)
     * @method array GetFileSystemEntries(string $regex)
     */
    /**
     * @return void
     */
    public function Create() {}

    /**
     * @return void
     */
    public function Delete() {}

    /**
     * @return array
     */
    public function GetEntries() {}

    /**
     * @return array
     */
    public function GetFileSystemEntries() {}

    /**
     * @return string
     */
    public static function GetCurrentDirectory() {}

    /**
     * @param string $path
     * @return void
     */
    public static function SetCurrentDirectory($path) {}

}
