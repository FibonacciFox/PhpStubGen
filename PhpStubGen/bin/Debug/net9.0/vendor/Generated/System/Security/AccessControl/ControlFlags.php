<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.ControlFlags
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * These flags affect the security descriptor behavior.
 */
class ControlFlags
{
    public const int None = 0;
    public const int OwnerDefaulted = 1;
    public const int GroupDefaulted = 2;
    public const int DiscretionaryAclPresent = 4;
    public const int DiscretionaryAclDefaulted = 8;
    public const int SystemAclPresent = 16;
    public const int SystemAclDefaulted = 32;
    public const int DiscretionaryAclUntrusted = 64;
    public const int ServerSecurity = 128;
    public const int DiscretionaryAclAutoInheritRequired = 256;
    public const int SystemAclAutoInheritRequired = 512;
    public const int DiscretionaryAclAutoInherited = 1024;
    public const int SystemAclAutoInherited = 2048;
    public const int DiscretionaryAclProtected = 4096;
    public const int SystemAclProtected = 8192;
    public const int RMControlValid = 16384;
    public const int SelfRelative = 32768;
}
