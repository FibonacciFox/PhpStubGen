<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.SubjectIdentifier
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  class defines the type of the identifier of a subject, such as a  or a .  The subject can be identified by the certificate issuer and serial number or the subject key.
 */
class SubjectIdentifier
{
    /**
     * @var \System\Security\Cryptography\Pkcs\SubjectIdentifierType
     * The  property retrieves the type of subject identifier. The subject can be identified by the certificate issuer and serial number or the subject key.
     */
    public $Type;

    /**
     * @var \System\Object
     * The  property retrieves the value of the subject identifier. Use the  property to determine the type of subject identifier, and use the  property to retrieve the corresponding value.
     */
    public $Value;

    /**
     * Verifies if the specified certificate's subject identifier matches current subject identifier instance.
     * @param \System\Security\Cryptography\X509Certificates\X509Certificate2 $certificate The certificate to match with the current subject identifier instance.
     * @return bool if the specified certificate's identifier matches the current subject identifier instance; otherwise, .
     */
    public function MatchesCertificate($certificate) {}

}
