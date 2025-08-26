<?php
declare(strict_types=1);

namespace BCrypt\Net;

/**
 * Stub generated from .NET type BCrypt.Net.HashType
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Type of SHA implementation to use Keys will be hashed, then base64 encoded before being passed to crypt. Unless legacy is selected in which case simply SHA384 hashed.
 */
class HashType
{
    public const int SHA256 = 0;
    public const int SHA384 = 1;
    public const int SHA512 = 2;
    public const int None = -1;
}
