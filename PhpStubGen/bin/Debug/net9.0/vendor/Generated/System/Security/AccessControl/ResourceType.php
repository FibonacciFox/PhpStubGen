<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.ResourceType
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the defined native object types.
 */
class ResourceType
{
    public const int Unknown = 0;
    public const int FileObject = 1;
    public const int Service = 2;
    public const int Printer = 3;
    public const int RegistryKey = 4;
    public const int LMShare = 5;
    public const int KernelObject = 6;
    public const int WindowObject = 7;
    public const int DSObject = 8;
    public const int DSObjectAll = 9;
    public const int ProviderDefined = 10;
    public const int WmiGuidObject = 11;
    public const int RegistryWow6432Key = 12;
}
