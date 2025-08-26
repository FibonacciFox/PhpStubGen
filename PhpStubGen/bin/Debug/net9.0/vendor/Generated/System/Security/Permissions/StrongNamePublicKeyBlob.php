<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.StrongNamePublicKeyBlob
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the public key information (called a blob) for a strong name. This class cannot be inherited.
 */
class StrongNamePublicKeyBlob
{
    /**
     * Gets or sets a value indicating whether the current public key blob is equal to the specified public key blob.
     * @param \System\Object $o An object containing a public key blob.
     * @return bool if the public key blob of the current object is equal to the public key blob of the  parameter; otherwise, .
     */
    public function Equals($o) {}

    /**
     * Returns a hash code based on the public key.
     * @return int The hash code based on the public key.
     */
    public function GetHashCode() {}

    /**
     * Creates and returns a string representation of the public key blob.
     * @return string A hexadecimal version of the public key blob.
     */
    public function ToString() {}

}
