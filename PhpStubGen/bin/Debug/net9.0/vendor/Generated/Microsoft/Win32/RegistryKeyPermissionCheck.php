<?php
declare(strict_types=1);

namespace Microsoft\Win32;

/**
 * Stub generated from .NET type Microsoft.Win32.RegistryKeyPermissionCheck
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies whether security checks are performed when opening registry keys and accessing their name/value pairs.
 */
class RegistryKeyPermissionCheck
{
    public const int Default = 0;
    public const int ReadSubTree = 1;
    public const int ReadWriteSubTree = 2;
}
