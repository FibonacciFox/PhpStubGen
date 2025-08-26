<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.Pkcs9SigningTime
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  class defines the signing date and time of a signature. A  object can  be used as an authenticated attribute of a  object when an authenticated date and time are to accompany a digital signature.
 */
class Pkcs9SigningTime extends \System\Security\Cryptography\Pkcs\Pkcs9AttributeObject
{
    /**
     * @var \System\DateTime
     * The  property retrieves a  structure that represents the date and time that the message was signed.
     */
    public $SigningTime;

    /**
     * Copies information from a  object.
     * @param \System\Security\Cryptography\AsnEncodedData $asnEncodedData The  object from which to copy information.
     * @return void
     */
    public function CopyFrom($asnEncodedData) {}

}
