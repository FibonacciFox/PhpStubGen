<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigurationPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a permission structure that allows methods or classes to access configuration files.
 */
class ConfigurationPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * Indicates whether the permission state for the  object is the  value of the  enumeration.
     * @return bool if the permission state for the  is the  value of ; otherwise, .
     */
    public function IsUnrestricted() {}

    /**
     * Returns a new  object with the same permission level.
     * @return \System\Security\IPermission A new  with the same permission level.
     */
    public function Copy() {}

    /**
     * Returns the logical union of the  object and an object that implements the  interface.
     * @param \System\Security\IPermission $target The object to perform the union with.
     * @return \System\Security\IPermission The logical union of the  and an object that implements .
     */
    public function Union($target) {}

    /**
     * Returns the logical intersection between the  object and a given object that implements the  interface.
     * @param \System\Security\IPermission $target The object containing the permissions to perform the intersection with.
     * @return \System\Security\IPermission The logical intersection between the  and a given object that implements .
     */
    public function Intersect($target) {}

    /**
     * Compares the  object with an object implementing the  interface.
     * @param \System\Security\IPermission $target The object to compare to.
     * @return bool if the permission state is equal; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Reads the value of the permission state from XML.
     * @param \System\Security\SecurityElement $securityElement The configuration element from which the permission state is read.
     * @return void
     */
    public function FromXml($securityElement) {}

    /**
     * Returns a  object with attribute values based on the current  object.
     * @return \System\Security\SecurityElement A  with attribute values based on the current .
     */
    public function ToXml() {}

}
