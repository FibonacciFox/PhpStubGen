<?php
declare(strict_types=1);

namespace System\Net;

/**
 * Stub generated from .NET type System.Net.WebPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Controls rights to access HTTP Internet resources.
 */
class WebPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * @var \System\Collections\IEnumerator
     * This property returns an enumeration of a single accept permissions held by this . The possible objects types contained in the returned enumeration are  and .
     */
    public $AcceptList;

    /**
     * @var \System\Collections\IEnumerator
     * This property returns an enumeration of a single connect permissions held by this . The possible objects types contained in the returned enumeration are  and .
     */
    public $ConnectList;

    /**
     * @method void AddPermission(\System\Net\NetworkAccess $access, \System\Text\RegularExpressions\Regex $uriRegex)
     */
    /**
     * Adds the specified URI string with the specified access rights to the current .
     * @param \System\Net\NetworkAccess $access A  that specifies the access rights that are granted to the URI.
     * @param string $uriString A string that describes the URI to which access rights are granted.
     * @return void
     */
    public function AddPermission($access, $uriString) {}

    /**
     * Creates a copy of a .
     * @return \System\Security\IPermission A new instance of the  class that has the same values as the original.
     */
    public function Copy() {}

    /**
     * Reconstructs a  from an XML encoding.
     * @param \System\Security\SecurityElement $securityElement The XML encoding from which to reconstruct the .
     * @return void
     */
    public function FromXml($securityElement) {}

    /**
     * Returns the logical intersection of two  instances.
     * @param \System\Security\IPermission $target The  to compare with the current instance.
     * @return \System\Security\IPermission A new  that represents the intersection of the current instance and the  parameter. If the intersection is empty, the method returns .
     */
    public function Intersect($target) {}

    /**
     * Determines whether the current  is a subset of the specified object.
     * @param \System\Security\IPermission $target The  to compare to the current .
     * @return bool if the current instance is a subset of the  parameter; otherwise, . If the target is , the method returns  for an empty current permission that is not unrestricted and  otherwise.
     */
    public function IsSubsetOf($target) {}

    /**
     * Checks the overall permission state of the .
     * @return bool if the  was created with the ; otherwise, .
     */
    public function IsUnrestricted() {}

    /**
     * Creates an XML encoding of a  and its current state.
     * @return \System\Security\SecurityElement A  that contains an XML-encoded representation of the , including state information.
     */
    public function ToXml() {}

    /**
     * Returns the logical union between two instances of the  class.
     * @param \System\Security\IPermission $target The  to combine with the current .
     * @return \System\Security\IPermission A  that represents the union of the current instance and the  parameter. If either  is , the method returns a  that is . If the target is , the method returns a copy of the current .
     */
    public function Union($target) {}

}
