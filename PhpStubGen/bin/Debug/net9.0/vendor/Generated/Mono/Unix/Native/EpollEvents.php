<?php
declare(strict_types=1);

namespace Mono\Unix\Native;

/**
 * Stub generated from .NET type Mono.Unix.Native.EpollEvents
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class EpollEvents
{
    public const int EPOLLIN = 1;
    public const int EPOLLPRI = 2;
    public const int EPOLLOUT = 4;
    public const int EPOLLERR = 8;
    public const int EPOLLHUP = 16;
    public const int EPOLLRDNORM = 64;
    public const int EPOLLRDBAND = 128;
    public const int EPOLLWRNORM = 256;
    public const int EPOLLWRBAND = 512;
    public const int EPOLLMSG = 1024;
    public const int EPOLLRDHUP = 8192;
    public const int EPOLLONESHOT = 1073741824;
    public const int EPOLLET = 2147483648;
}
