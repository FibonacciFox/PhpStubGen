<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.UnixSymbolicLinkInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class UnixSymbolicLinkInfo extends \Mono\Unix\UnixFileSystemInfo
{
    /**
     * @var string
     */
    public $Name;

    /**
     * @var \Mono\Unix\UnixFileSystemInfo
     */
    public $Contents;

    /**
     * @var string
     */
    public $ContentsPath;

    /**
     * @var bool
     */
    public $HasContents;

    /**
     * @method void CreateSymbolicLinkTo(\Mono\Unix\UnixFileSystemInfo $path)
     */
    /**
     * @return \Mono\Unix\UnixFileSystemInfo
     */
    public function GetContents() {}

    /**
     * @param string $path
     * @return void
     */
    public function CreateSymbolicLinkTo($path) {}

    /**
     * @return void
     */
    public function Delete() {}

    /**
     * @param int $owner
     * @param int $group
     * @return void
     */
    public function SetOwner($owner, $group) {}

}
