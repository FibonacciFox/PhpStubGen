<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpCompareResult
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The result of a file comparison operation.
 */
class FtpCompareResult
{
    public const int Equal = 1;
    public const int NotEqual = 2;
    public const int FileNotExisting = 3;
    public const int ChecksumNotSupported = 4;
}
