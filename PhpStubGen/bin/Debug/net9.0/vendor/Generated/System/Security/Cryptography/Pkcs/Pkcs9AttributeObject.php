<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.Pkcs9AttributeObject
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an attribute used for CMS/PKCS #7 and PKCS #9 operations.
 */
class Pkcs9AttributeObject extends \System\Security\Cryptography\AsnEncodedData
{
    /**
     * @var \System\Security\Cryptography\Oid
     * Gets an  object that represents the type of attribute associated with this  object.
     */
    public $Oid;

    /**
     * Copies a PKCS #9 attribute type and value for this  from the specified  object.
     * @param \System\Security\Cryptography\AsnEncodedData $asnEncodedData An object that contains the PKCS #9 attribute type and value to use.
     * @return void
     */
    public function CopyFrom($asnEncodedData) {}

}
