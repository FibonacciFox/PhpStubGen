<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.SubjectIdentifierOrKey
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  class defines the type of the identifier of a subject, such as a  or a .  The subject can be identified by the certificate issuer and serial number, the hash of the subject key, or the subject key.
 */
class SubjectIdentifierOrKey
{
    /**
     * @var \System\Security\Cryptography\Pkcs\SubjectIdentifierOrKeyType
     * The  property retrieves the type of subject identifier or key. The subject can be identified by the certificate issuer and serial number, the hash of the subject key, or the subject key.
     */
    public $Type;

    /**
     * @var \System\Object
     * The  property retrieves the value of the subject identifier or  key. Use the  property to determine the type of subject identifier or key, and use the  property to retrieve the corresponding value.
     */
    public $Value;

}
