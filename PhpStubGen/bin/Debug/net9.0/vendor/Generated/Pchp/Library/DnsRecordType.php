<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Network.DnsRecordType
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Types of the DNS record.
 */
class DnsRecordType
{
    public const int Ip4Address = 1;
    public const int NameServer = 2;
    public const int Alias = 16;
    public const int StartOfAuthority = 32;
    public const int Pointer = 2048;
    public const int HostInfo = 4096;
    public const int CertificationAuthorityAuthorization = 8192;
    public const int Mail = 16384;
    public const int Text = 32768;
    public const int A6 = 16777216;
    public const int ServiceRecord = 33554432;
    public const int NameAuthorityPointer = 67108864;
    public const int Ip6Address = 134217728;
    public const int Any = 268435456;
}
