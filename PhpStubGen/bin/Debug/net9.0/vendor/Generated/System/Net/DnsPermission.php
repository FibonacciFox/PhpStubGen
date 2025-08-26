<?php
declare(strict_types=1);

namespace System\Net;

/**
 * Stub generated from .NET type System.Net.DnsPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Controls rights to access Domain Name System (DNS) servers on the network.
 */
class DnsPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * Creates an identical copy of the current permission instance.
     * @return \System\Security\IPermission A new instance of the  class that is an identical copy of the current instance.
     */
    public function Copy() {}

    /**
     * Reconstructs a  instance from an XML encoding.
     * @param \System\Security\SecurityElement $securityElement The XML encoding to use to reconstruct the  instance.
     * @return void
     */
    public function FromXml($securityElement) {}

    /**
     * Creates a permission instance that is the intersection of the current permission instance and the specified permission instance.
     * @param \System\Security\IPermission $target The  instance to intersect with the current instance.
     * @return \System\Security\IPermission A  instance that represents the intersection of the current  instance with the specified  instance, or  if the intersection is empty. If both the current instance and  are unrestricted, this method returns a new  instance that is unrestricted; otherwise, it returns .
     */
    public function Intersect($target) {}

    /**
     * Determines whether the current permission instance is a subset of the specified permission instance.
     * @param \System\Security\IPermission $target The second  instance to be tested for the subset relationship.
     * @return bool if the current instance is unrestricted and  is either  or unrestricted; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Checks the overall permission state of the object.
     * @return bool if the  instance was created with ; otherwise, .
     */
    public function IsUnrestricted() {}

    /**
     * Creates an XML encoding of a  instance and its current state.
     * @return \System\Security\SecurityElement A  instance that contains an XML-encoded representation of the security object, including state information.
     */
    public function ToXml() {}

    /**
     * Creates a permission instance that is the union of the current permission instance and the specified permission instance.
     * @param \System\Security\IPermission $target The  instance to combine with the current instance.
     * @return \System\Security\IPermission A  instance that represents the union of the current  instance with the specified  instance. If  is , this method returns a copy of the current instance. If the current instance or  is unrestricted, this method returns a  instance that is unrestricted; otherwise, it returns a  instance that is restricted.
     */
    public function Union($target) {}

}
