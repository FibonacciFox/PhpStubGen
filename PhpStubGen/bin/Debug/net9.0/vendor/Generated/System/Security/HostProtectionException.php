<?php
declare(strict_types=1);

namespace System\Security;

/**
 * Stub generated from .NET type System.Security.HostProtectionException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The exception that is thrown when a denied host resource is detected.
 */
class HostProtectionException extends \System\SystemException
{
    /**
     * @var \System\Security\Permissions\HostProtectionResource
     * Gets or sets the demanded host protection resources that caused the exception to be thrown.
     */
    public $DemandedResources;

    /**
     * @var \System\Security\Permissions\HostProtectionResource
     * Gets or sets the host protection resources that are inaccessible to partially trusted code.
     */
    public $ProtectedResources;

    /**
     * Returns a string representation of the current host protection exception.
     * @return string A string representation of the current .
     */
    public function ToString() {}

    /**
     * @param \System\Runtime\Serialization\SerializationInfo $info
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @return void
     */
    public function GetObjectData($info, $context) {}

}
