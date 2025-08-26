<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.UnixUserInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class UnixUserInfo
{
    /**
     * @var string
     */
    public $UserName;

    /**
     * @var string
     */
    public $Password;

    /**
     * @var int
     */
    public $UserId;

    /**
     * @var \Mono\Unix\UnixGroupInfo
     */
    public $Group;

    /**
     * @var int
     */
    public $GroupId;

    /**
     * @var string
     */
    public $GroupName;

    /**
     * @var string
     */
    public $RealName;

    /**
     * @var string
     */
    public $HomeDirectory;

    /**
     * @var string
     */
    public $ShellProgram;

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return \Mono\Unix\UnixUserInfo
     */
    public static function GetRealUser() {}

    /**
     * @return int
     */
    public static function GetRealUserId() {}

    /**
     * @return string
     */
    public static function GetLoginName() {}

    /**
     * @return \Mono\Unix\Native\Passwd
     */
    public function ToPasswd() {}

    /**
     * @return array
     */
    public static function GetLocalUsers() {}

}
