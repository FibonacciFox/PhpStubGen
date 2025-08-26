<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.Pkcs12CertBag
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the PKCS#12 CertBag. This class cannot be inherited.
 */
class Pkcs12CertBag extends \System\Security\Cryptography\Pkcs\Pkcs12SafeBag
{
    /**
     * @var bool
     * Gets a value indicating whether the content type of the encoded certificate value is the X.509 public key certificate content type.
     */
    public $IsX509Certificate;

    /**
     * Gets the Object Identifier (OID) which identifies the content type of the encoded certificte value.
     * @return \System\Security\Cryptography\Oid The Object Identifier (OID) which identifies the content type of the encoded certificate value.
     */
    public function GetCertificateType() {}

    /**
     * Gets the contents of the CertBag interpreted as an X.509 public key certificate.
     * @return \System\Security\Cryptography\X509Certificates\X509Certificate2 A certificate decoded from the contents of the CertBag.
     */
    public function GetCertificate() {}

}
