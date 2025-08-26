<?php
declare(strict_types=1);

namespace Avalonia\Data;

/**
 * Stub generated from .NET type Avalonia.Data.BindingPriority
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The priority of a value or binding.
 */
class BindingPriority
{
    public const int LocalValue = 0;
    public const int StyleTrigger = 1;
    public const int Template = 2;
    public const int TemplatedParent = 2;
    public const int Style = 3;
    public const int Inherited = 4;
    public const int Unset = 2147483647;
    public const int Animation = -1;
}
