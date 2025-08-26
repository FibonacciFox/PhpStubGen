<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.UnixGroupInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class UnixGroupInfo
{
    /**
     * @var string
     */
    public $GroupName;

    /**
     * @var string
     */
    public $Password;

    /**
     * @var int
     */
    public $GroupId;

    /**
     * @return array
     */
    public function GetMembers() {}

    /**
     * @return array
     */
    public function GetMemberNames() {}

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
     * @return \Mono\Unix\Native\Group
     */
    public function ToGroup() {}

    /**
     * @return array
     */
    public static function GetLocalGroups() {}

}
