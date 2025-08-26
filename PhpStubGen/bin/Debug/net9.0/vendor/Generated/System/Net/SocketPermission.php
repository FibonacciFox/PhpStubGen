<?php
declare(strict_types=1);

namespace System\Net;

/**
 * Stub generated from .NET type System.Net.SocketPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Controls rights to make or accept connections on a transport address.
 */
class SocketPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * @var \System\Collections\IEnumerator
     * Gets a list of  instances that identifies the endpoints that can be accepted under this permission instance.
     */
    public $AcceptList;

    /**
     * @var \System\Collections\IEnumerator
     * Gets a list of  instances that identifies the endpoints that can be connected to under this permission instance.
     */
    public $ConnectList;

    /**
     * Adds a permission to the set of permissions for a transport address.
     * @param \System\Net\NetworkAccess $access One of the  values.
     * @param \System\Net\TransportType $transport One of the  values.
     * @param string $hostName The host name for the transport address.
     * @param int $portNumber The port number for the transport address.
     * @return void
     */
    public function AddPermission($access, $transport, $hostName, $portNumber) {}

    /**
     * Creates a copy of a  instance.
     * @return \System\Security\IPermission A new instance of the  class that is a copy of the current instance.
     */
    public function Copy() {}

    /**
     * Reconstructs a  instance for an XML encoding.
     * @param \System\Security\SecurityElement $securityElement The XML encoding used to reconstruct the  instance.
     * @return void
     */
    public function FromXml($securityElement) {}

    /**
     * Returns the logical intersection between two  instances.
     * @param \System\Security\IPermission $target The  instance to intersect with the current instance.
     * @return \System\Security\IPermission The  instance that represents the intersection of two  instances. If the intersection is empty, the method returns . If the  parameter is a null reference, the method returns .
     */
    public function Intersect($target) {}

    /**
     * Determines if the current permission is a subset of the specified permission.
     * @param \System\Security\IPermission $target A  that is to be tested for the subset relationship.
     * @return bool If  is , this method returns  if the current instance defines no permissions; otherwise, . If  is not , this method returns  if the current instance defines a subset of  permissions; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Checks the overall permission state of the object.
     * @return bool if the  instance is created with the  value from ; otherwise, .
     */
    public function IsUnrestricted() {}

    /**
     * Creates an XML encoding of a  instance and its current state.
     * @return \System\Security\SecurityElement A  instance that contains an XML-encoded representation of the  instance, including state information.
     */
    public function ToXml() {}

    /**
     * Returns the logical union between two  instances.
     * @param \System\Security\IPermission $target The  instance to combine with the current instance.
     * @return \System\Security\IPermission The  instance that represents the union of two  instances. If  parameter is , it returns a copy of the current instance.
     */
    public function Union($target) {}

}
