<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpVerify
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines if additional verification and actions upon failure that should be performed when uploading/downloading files using the high-level APIs.  Ignored if the FTP server does not support any hashing algorithms.
 */
class FtpVerify
{
    public const int None = 0;
    public const int Retry = 1;
    public const int Delete = 2;
    public const int Throw = 4;
    public const int OnlyChecksum = 8;
}
