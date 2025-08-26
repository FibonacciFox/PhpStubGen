<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpError
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines how multi-file processes should handle a processing error.
 */
class FtpError
{
    public const int None = 0;
    public const int DeleteProcessed = 1;
    public const int Stop = 2;
    public const int Throw = 4;
}
