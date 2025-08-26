<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.WindowCloseReason
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the reason that a window was closed.
 */
class WindowCloseReason
{
    public const int Undefined = 0;
    public const int WindowClosing = 1;
    public const int OwnerWindowClosing = 2;
    public const int ApplicationShutdown = 3;
    public const int OSShutdown = 4;
}
