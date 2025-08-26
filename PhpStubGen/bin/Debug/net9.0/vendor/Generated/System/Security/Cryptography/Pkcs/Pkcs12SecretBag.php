<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.Pkcs12SecretBag
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the SecretBag from PKCS#12, a container whose contents are arbitrary data with a type identifier. This class cannot be inherited.
 */
class Pkcs12SecretBag extends \System\Security\Cryptography\Pkcs\Pkcs12SafeBag
{
    /**
     * Gets the Object Identifier (OID) which identifies the data type of the secret value.
     * @return \System\Security\Cryptography\Oid The Object Identifier (OID) which identifies the data type of the secret value.
     */
    public function GetSecretType() {}

}
