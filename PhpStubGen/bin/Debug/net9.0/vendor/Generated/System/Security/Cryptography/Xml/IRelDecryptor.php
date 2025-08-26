<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.IRelDecryptor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines methods that decrypt an XrML  element.
 */
interface IRelDecryptor
{
    /**
     * Decrypts an XrML  element that is contained within a  object.
     * @param \System\Security\Cryptography\Xml\EncryptionMethod $encryptionMethod An  object that encapsulates the algorithm used for XML encryption.
     * @param \System\Security\Cryptography\Xml\KeyInfo $keyInfo A  object that contains an asymmetric key to use for decryption.
     * @param \System\IO\Stream $toDecrypt A stream object that contains an  element to decrypt.
     * @return \System\IO\Stream A  object that contains a decrypted  element.
     */
    public function Decrypt($encryptionMethod, $keyInfo, $toDecrypt);

}
