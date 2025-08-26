<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.Pkcs12Info
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the data from PKCS#12 PFX contents. This class cannot be inherited.
 */
class Pkcs12Info
{
    /**
     * @var \System\Security\Cryptography\Pkcs\Pkcs12IntegrityMode
     * Gets a value that indicates the type of tamper protection provided for the  contents.
     */
    public $IntegrityMode;

    /**
     * Attempts to verify the integrity of the  contents with a password represented by a .
     * @param string $password The password to use to attempt to verify integrity.
     * @return bool if the password successfully verifies the integrity of the  contents;  if the password is not correct or the contents have been altered.
     */
    public function VerifyMac($password) {}

}
