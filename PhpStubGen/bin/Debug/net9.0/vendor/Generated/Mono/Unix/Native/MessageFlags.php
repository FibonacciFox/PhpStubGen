<?php
declare(strict_types=1);

namespace Mono\Unix\Native;

/**
 * Stub generated from .NET type Mono.Unix.Native.MessageFlags
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MessageFlags
{
    public const int MSG_OOB = 1;
    public const int MSG_PEEK = 2;
    public const int MSG_DONTROUTE = 4;
    public const int MSG_CTRUNC = 8;
    public const int MSG_PROXY = 16;
    public const int MSG_TRUNC = 32;
    public const int MSG_DONTWAIT = 64;
    public const int MSG_EOR = 128;
    public const int MSG_WAITALL = 256;
    public const int MSG_FIN = 512;
    public const int MSG_SYN = 1024;
    public const int MSG_CONFIRM = 2048;
    public const int MSG_RST = 4096;
    public const int MSG_ERRQUEUE = 8192;
    public const int MSG_NOSIGNAL = 16384;
    public const int MSG_MORE = 32768;
    public const int MSG_WAITFORONE = 65536;
    public const int MSG_FASTOPEN = 536870912;
    public const int MSG_CMSG_CLOEXEC = 1073741824;
}
