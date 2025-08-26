<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.Rfc3161TimestampTokenInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Rfc3161TimestampTokenInfo
{
    /**
     * @var int
     */
    public $Version;

    /**
     * @var \System\Security\Cryptography\Oid
     */
    public $PolicyId;

    /**
     * @var \System\Security\Cryptography\Oid
     */
    public $HashAlgorithmId;

    /**
     * @var \System\DateTimeOffset
     */
    public $Timestamp;

    /**
     * @var bool
     */
    public $IsOrdering;

    /**
     * @var bool
     */
    public $HasExtensions;

    /**
     * @return \System\Security\Cryptography\X509Certificates\X509ExtensionCollection
     */
    public function GetExtensions() {}

    /**
     * @return array
     */
    public function Encode() {}

}
