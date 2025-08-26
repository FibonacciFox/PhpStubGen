<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlGuidFormat
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Determines which column type (if any) should be read as a System.Guid.
 */
class MySqlGuidFormat
{
    public const int Default = 0;
    public const int None = 1;
    public const int Char36 = 2;
    public const int Char32 = 3;
    public const int Binary16 = 4;
    public const int TimeSwapBinary16 = 5;
    public const int LittleEndianBinary16 = 6;
}
