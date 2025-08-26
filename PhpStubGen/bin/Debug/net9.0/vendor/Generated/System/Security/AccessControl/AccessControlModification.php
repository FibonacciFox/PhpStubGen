<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.AccessControlModification
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the type of access control modification to perform. This enumeration is used by methods of the  class and its descendents.
 */
class AccessControlModification
{
    public const int Add = 0;
    public const int Set = 1;
    public const int Reset = 2;
    public const int Remove = 3;
    public const int RemoveAll = 4;
    public const int RemoveSpecific = 5;
}
