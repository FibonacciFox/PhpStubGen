<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.CmsRecipient
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  class defines the recipient of a CMS/PKCS #7 message.
 */
class CmsRecipient
{
    /**
     * @var \System\Security\Cryptography\RSAEncryptionPadding
     * Gets the RSA encryption padding to use when encrypting for this recipient.
     */
    public $RSAEncryptionPadding;

    /**
     * @var \System\Security\Cryptography\Pkcs\SubjectIdentifierType
     * Gets the scheme to use for identifying which recipient certificate was used.
     */
    public $RecipientIdentifierType;

    /**
     * @var \System\Security\Cryptography\X509Certificates\X509Certificate2
     * Gets the certificate to use when encrypting for this recipient.
     */
    public $Certificate;

}
