<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpLocalExists
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Determines how we handle partially downloaded files
 */
class FtpLocalExists
{
    public const int Overwrite = 0;
    public const int Resume = 1;
    public const int Skip = 2;
    public const int Append = 3;
}
