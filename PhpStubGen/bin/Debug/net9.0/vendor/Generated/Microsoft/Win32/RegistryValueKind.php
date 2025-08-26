<?php
declare(strict_types=1);

namespace Microsoft\Win32;

/**
 * Stub generated from .NET type Microsoft.Win32.RegistryValueKind
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the data types to use when storing values in the registry, or identifies the data type of a value in the registry.
 */
class RegistryValueKind
{
    public const int Unknown = 0;
    public const int String = 1;
    public const int ExpandString = 2;
    public const int Binary = 3;
    public const int DWord = 4;
    public const int MultiString = 7;
    public const int QWord = 11;
    public const int None = -1;
}
