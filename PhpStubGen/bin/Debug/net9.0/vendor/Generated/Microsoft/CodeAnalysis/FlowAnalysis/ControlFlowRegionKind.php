<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.FlowAnalysis.ControlFlowRegionKind
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines kinds of regions that can be present in a
 */
class ControlFlowRegionKind
{
    public const int Root = 0;
    public const int LocalLifetime = 1;
    public const int Try = 2;
    public const int Filter = 3;
    public const int Catch = 4;
    public const int FilterAndHandler = 5;
    public const int TryAndCatch = 6;
    public const int Finally = 7;
    public const int TryAndFinally = 8;
    public const int StaticLocalInitializer = 9;
    public const int ErroneousBody = 10;
}
