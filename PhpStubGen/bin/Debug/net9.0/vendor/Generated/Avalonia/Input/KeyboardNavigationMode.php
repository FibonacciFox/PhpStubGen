<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.KeyboardNavigationMode
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the mode of keyboard traversal within a container when the tab or arrow keys are pressed.
 */
class KeyboardNavigationMode
{
    public const int Continue = 0;
    public const int Cycle = 1;
    public const int Contained = 2;
    public const int Once = 3;
    public const int None = 4;
    public const int Local = 5;
}
