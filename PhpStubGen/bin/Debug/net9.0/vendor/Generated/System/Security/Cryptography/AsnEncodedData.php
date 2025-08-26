<?php
declare(strict_types=1);

namespace System\Security\Cryptography;

/**
 * Stub generated from .NET type System.Security.Cryptography.AsnEncodedData
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class AsnEncodedData
{
    /**
     * @var \System\Security\Cryptography\Oid
     */
    public $Oid;

    /**
     * @var array
     */
    public $RawData;

    /**
     * @param \System\Security\Cryptography\AsnEncodedData $asnEncodedData
     * @return void
     */
    public function CopyFrom($asnEncodedData) {}

    /**
     * @param bool $multiLine
     * @return string
     */
    public function Format($multiLine) {}

}
