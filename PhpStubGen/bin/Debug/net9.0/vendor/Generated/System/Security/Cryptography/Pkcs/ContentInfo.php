<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.ContentInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  class represents the CMS/PKCS #7 ContentInfo data structure as defined in the CMS/PKCS #7 standards document. This data structure is the basis for all CMS/PKCS #7 messages.
 */
class ContentInfo
{
    /**
     * @var \System\Security\Cryptography\Oid
     * The  property  retrieves the  object that contains the  (OID)  of the content type of the inner content of the CMS/PKCS #7 message.
     */
    public $ContentType;

    /**
     * @var array
     * The  property  retrieves the content of the CMS/PKCS #7 message.
     */
    public $Content;

    /**
     * The  static method  retrieves the outer content type of the encoded  message represented by an array of byte values.
     * @param array $encodedMessage An array of byte values that represents the encoded  message from which to retrieve the outer content type.
     * @return \System\Security\Cryptography\Oid If the method succeeds, the method returns an  object that contains the outer content type of the specified encoded  message. If the method fails, it throws an exception.
     */
    public static function GetContentType($encodedMessage) {}

}
