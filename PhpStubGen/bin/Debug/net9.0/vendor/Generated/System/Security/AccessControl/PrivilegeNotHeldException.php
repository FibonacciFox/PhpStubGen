<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.PrivilegeNotHeldException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The exception that is thrown when a method in the  namespace attempts to enable a privilege that it does not have.
 */
class PrivilegeNotHeldException extends \System\UnauthorizedAccessException
{
    /**
     * @var string
     * Gets the name of the privilege that is not enabled.
     */
    public $PrivilegeName;

    /**
     * Sets the  parameter with information about the exception.
     * @param \System\Runtime\Serialization\SerializationInfo $info The  that holds the serialized object data about the exception being thrown.
     * @param \System\Runtime\Serialization\StreamingContext $context The  that contains contextual information about the source or destination.
     * @return void
     */
    public function GetObjectData($info, $context) {}

}
