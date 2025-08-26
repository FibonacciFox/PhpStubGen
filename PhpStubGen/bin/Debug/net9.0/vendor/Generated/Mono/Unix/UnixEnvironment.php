<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.UnixEnvironment
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class UnixEnvironment
{
    /**
     * @var string
     */
    public static $CurrentDirectory;

    /**
     * @var string
     */
    public static $MachineName;

    /**
     * @var string
     */
    public static $UserName;

    /**
     * @var \Mono\Unix\UnixGroupInfo
     */
    public static $RealGroup;

    /**
     * @var int
     */
    public static $RealGroupId;

    /**
     * @var \Mono\Unix\UnixUserInfo
     */
    public static $RealUser;

    /**
     * @var int
     */
    public static $RealUserId;

    /**
     * @var \Mono\Unix\UnixGroupInfo
     */
    public static $EffectiveGroup;

    /**
     * @var int
     */
    public static $EffectiveGroupId;

    /**
     * @var \Mono\Unix\UnixUserInfo
     */
    public static $EffectiveUser;

    /**
     * @var int
     */
    public static $EffectiveUserId;

    /**
     * @var string
     */
    public static $Login;

    /**
     * @param \Mono\Unix\Native\SysconfName $name
     * @return int
     */
    public static function GetConfigurationValue($name) {}

    /**
     * @param \Mono\Unix\Native\ConfstrName $name
     * @return string
     */
    public static function GetConfigurationString($name) {}

    /**
     * @param int $inc
     * @return void
     */
    public static function SetNiceValue($inc) {}

    /**
     * @return int
     */
    public static function CreateSession() {}

    /**
     * @return void
     */
    public static function SetProcessGroup() {}

    /**
     * @return int
     */
    public static function GetProcessGroup() {}

    /**
     * @return array
     */
    public static function GetSupplementaryGroups() {}

    /**
     * @param array $groups
     * @return void
     */
    public static function SetSupplementaryGroups($groups) {}

    /**
     * @return array
     */
    public static function GetSupplementaryGroupIds() {}

    /**
     * @param array $list
     * @return void
     */
    public static function SetSupplementaryGroupIds($list) {}

    /**
     * @return int
     */
    public static function GetParentProcessId() {}

    /**
     * @return \Mono\Unix\UnixProcess
     */
    public static function GetParentProcess() {}

    /**
     * @return array
     */
    public static function GetUserShells() {}

}
