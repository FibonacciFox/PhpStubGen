<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpRemoteExists
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the behavior for uploading/downloading files that already exist
 */
class FtpRemoteExists
{
    public const int NoCheck = 0;
    public const int ResumeNoCheck = 1;
    public const int AddToEndNoCheck = 2;
    public const int Skip = 3;
    public const int Overwrite = 4;
    public const int Resume = 5;
    public const int AddToEnd = 6;
    public const int Append = 7;
}
