<?php
declare(strict_types=1);

namespace Tmds\DBus\Protocol;

/**
 * Stub generated from .NET type Tmds.DBus.Protocol.ObserverFlags
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ObserverFlags
{
    public const int None = 0;
    public const int EmitOnConnectionDispose = 1;
    public const int EmitOnObserverDispose = 2;
    public const int EmitOnDispose = 3;
    public const int NoSubscribe = 4;
}
