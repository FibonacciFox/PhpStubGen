<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpResponseType
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The type of response the server responded with
 */
class FtpResponseType
{
    public const int None = 0;
    public const int PositivePreliminary = 1;
    public const int PositiveCompletion = 2;
    public const int PositiveIntermediate = 3;
    public const int TransientNegativeCompletion = 4;
    public const int PermanentNegativeCompletion = 5;
}
