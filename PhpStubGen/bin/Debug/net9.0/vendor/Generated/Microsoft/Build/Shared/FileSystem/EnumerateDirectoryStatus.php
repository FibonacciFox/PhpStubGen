<?php
declare(strict_types=1);

namespace Microsoft\Build\Shared\FileSystem;

/**
 * Stub generated from .NET type Microsoft.Build.Shared.FileSystem.WindowsNative.EnumerateDirectoryStatus
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Status of attempting to enumerate a directory.
 */
class EnumerateDirectoryStatus
{
    public const int Success = 0;
    public const int SearchDirectoryNotFound = 1;
    public const int CannotEnumerateFile = 2;
    public const int AccessDenied = 3;
    public const int UnknownError = 4;
}
