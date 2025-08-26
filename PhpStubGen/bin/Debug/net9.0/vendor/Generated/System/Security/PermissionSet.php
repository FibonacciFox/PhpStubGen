<?php
declare(strict_types=1);

namespace System\Security;

/**
 * Stub generated from .NET type System.Security.PermissionSet
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PermissionSet implements \System\Collections\ICollection, \System\Runtime\Serialization\IDeserializationCallback, \System\Security\ISecurityEncodable, \System\Security\IStackWalk
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @var bool
     */
    public $IsReadOnly;

    /**
     * @var bool
     */
    public $IsSynchronized;

    /**
     * @var \System\Object
     */
    public $SyncRoot;

    /**
     * @param \System\Security\IPermission $perm
     * @return \System\Security\IPermission
     */
    public function AddPermission($perm) {}

    /**
     * @return void
     */
    public function Assert() {}

    /**
     * @return bool
     */
    public function ContainsNonCodeAccessPermissions() {}

    /**
     * @param string $inFormat
     * @param array $inData
     * @param string $outFormat
     * @return array
     */
    public static function ConvertPermissionSet($inFormat, $inData, $outFormat) {}

    /**
     * @return \System\Security\PermissionSet
     */
    public function Copy() {}

    /**
     * @param \System\Array $array
     * @param int $index
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * @return void
     */
    public function Demand() {}

    /**
     * @return void
     */
    public function Deny() {}

    /**
     * @param \System\Object $o
     * @return bool
     */
    public function Equals($o) {}

    /**
     * @param \System\Security\SecurityElement $et
     * @return void
     */
    public function FromXml($et) {}

    /**
     * @return \System\Collections\IEnumerator
     */
    public function GetEnumerator() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Type $permClass
     * @return \System\Security\IPermission
     */
    public function GetPermission($permClass) {}

    /**
     * @param \System\Security\PermissionSet $other
     * @return \System\Security\PermissionSet
     */
    public function Intersect($other) {}

    /**
     * @return bool
     */
    public function IsEmpty() {}

    /**
     * @param \System\Security\PermissionSet $target
     * @return bool
     */
    public function IsSubsetOf($target) {}

    /**
     * @return bool
     */
    public function IsUnrestricted() {}

    /**
     * @return void
     */
    public function PermitOnly() {}

    /**
     * @param \System\Type $permClass
     * @return \System\Security\IPermission
     */
    public function RemovePermission($permClass) {}

    /**
     * @return void
     */
    public static function RevertAssert() {}

    /**
     * @param \System\Security\IPermission $perm
     * @return \System\Security\IPermission
     */
    public function SetPermission($perm) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return \System\Security\SecurityElement
     */
    public function ToXml() {}

    /**
     * @param \System\Security\PermissionSet $other
     * @return \System\Security\PermissionSet
     */
    public function Union($other) {}

    /**
     * @return int
     */
    public function get_Count() {}

    /**
     * @return \System\Object
     */
    public function get_SyncRoot() {}

    /**
     * @return bool
     */
    public function get_IsSynchronized() {}

    /**
     * @param \System\Object $sender
     * @return void
     */
    public function OnDeserialization($sender) {}

}
