<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.FileUploadError
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * File upload errors.
 */
class FileUploadError
{
    public const int None = 0;
    public const int SizeExceededOnServer = 1;
    public const int SizeExceededOnClient = 2;
    public const int Partial = 3;
    public const int NoFile = 4;
    public const int NoTempDirectory = 5;
    public const int CantWrite = 6;
    public const int ErrorExtension = 7;
}
