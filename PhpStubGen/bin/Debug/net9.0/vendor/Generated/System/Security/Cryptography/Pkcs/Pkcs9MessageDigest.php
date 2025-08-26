<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.Pkcs9MessageDigest
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  class defines the message digest of a CMS/PKCS #7 message.
 */
class Pkcs9MessageDigest extends \System\Security\Cryptography\Pkcs\Pkcs9AttributeObject
{
    /**
     * @var array
     * The  property retrieves the message digest.
     */
    public $MessageDigest;

    /**
     * Copies information from an  object.
     * @param \System\Security\Cryptography\AsnEncodedData $asnEncodedData The  object from which to copy information.
     * @return void
     */
    public function CopyFrom($asnEncodedData) {}

}
