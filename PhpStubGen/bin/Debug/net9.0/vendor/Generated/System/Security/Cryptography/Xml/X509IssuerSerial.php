<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.X509IssuerSerial
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the <> element of an XML digital signature.
 */
class X509IssuerSerial extends \System\ValueType
{
    /**
     * @var string
     * Gets or sets an X.509 certificate issuer's distinguished name.
     */
    public $IssuerName;

    /**
     * @var string
     * Gets or sets an X.509 certificate issuer's serial number.
     */
    public $SerialNumber;

}
