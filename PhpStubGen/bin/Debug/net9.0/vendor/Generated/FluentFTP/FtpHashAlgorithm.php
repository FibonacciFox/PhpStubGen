<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpHashAlgorithm
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Different types of hashing algorithms for computing checksums.
 */
class FtpHashAlgorithm
{
    public const int NONE = 0;
    public const int SHA1 = 1;
    public const int SHA256 = 2;
    public const int SHA512 = 4;
    public const int MD5 = 8;
    public const int CRC = 16;
}
