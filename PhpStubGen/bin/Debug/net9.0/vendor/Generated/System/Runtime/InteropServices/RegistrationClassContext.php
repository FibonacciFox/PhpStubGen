<?php
declare(strict_types=1);

namespace System\Runtime\InteropServices;

/**
 * Stub generated from .NET type System.Runtime.InteropServices.RegistrationClassContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RegistrationClassContext
{
    public const int InProcessServer = 1;
    public const int InProcessHandler = 2;
    public const int LocalServer = 4;
    public const int InProcessServer16 = 8;
    public const int RemoteServer = 16;
    public const int InProcessHandler16 = 32;
    public const int Reserved1 = 64;
    public const int Reserved2 = 128;
    public const int Reserved3 = 256;
    public const int Reserved4 = 512;
    public const int NoCodeDownload = 1024;
    public const int Reserved5 = 2048;
    public const int NoCustomMarshal = 4096;
    public const int EnableCodeDownload = 8192;
    public const int NoFailureLog = 16384;
    public const int DisableActivateAsActivator = 32768;
    public const int EnableActivateAsActivator = 65536;
    public const int FromDefaultContext = 131072;
}
