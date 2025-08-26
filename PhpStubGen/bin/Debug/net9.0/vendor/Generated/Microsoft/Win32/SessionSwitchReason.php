<?php
declare(strict_types=1);

namespace Microsoft\Win32;

/**
 * Stub generated from .NET type Microsoft.Win32.SessionSwitchReason
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines identifiers used to represent the type of a session switch event.
 */
class SessionSwitchReason
{
    public const int ConsoleConnect = 1;
    public const int ConsoleDisconnect = 2;
    public const int RemoteConnect = 3;
    public const int RemoteDisconnect = 4;
    public const int SessionLogon = 5;
    public const int SessionLogoff = 6;
    public const int SessionLock = 7;
    public const int SessionUnlock = 8;
    public const int SessionRemoteControl = 9;
}
