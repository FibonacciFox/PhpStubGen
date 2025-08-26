<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.Pkcs12ConfidentialityMode
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the kind of encryption associated with a PKCS#12 SafeContents value.
 */
class Pkcs12ConfidentialityMode
{
    public const int Unknown = 0;
    public const int None = 1;
    public const int Password = 2;
    public const int PublicKey = 3;
}
