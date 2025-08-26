<?php
declare(strict_types=1);

namespace Isopoh\Cryptography\Argon2;

/**
 * Stub generated from .NET type Isopoh.Cryptography.Argon2.EncodeExtension
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension to encode an Argon2 hash string.
 */
abstract class EncodeExtension
{
    /**
     * Encodes an Argon2 instance into a string.
     * @param \Isopoh\Cryptography\Argon2\Argon2Config $config To encode.
     * @param array $hash The hash to put in the encoded string. May be null.
     * @return string The encoded Argon2 instance.
     */
    public static function EncodeString($config, $hash) {}

    /**
     * Make an Argon2 B64 string which is an RFC 4648 Base64 string without the trailing '=' padding.
     * @param array $buf The buffer to convert to a string.
     * @return string The Argon2 B64 string.
     */
    public static function ToB64String($buf) {}

}
