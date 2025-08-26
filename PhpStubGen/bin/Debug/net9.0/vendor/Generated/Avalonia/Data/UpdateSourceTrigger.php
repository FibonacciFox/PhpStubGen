<?php
declare(strict_types=1);

namespace Avalonia\Data;

/**
 * Stub generated from .NET type Avalonia.Data.UpdateSourceTrigger
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes the timing of binding source updates.
 */
class UpdateSourceTrigger
{
    public const int Default = 0;
    public const int PropertyChanged = 1;
    public const int LostFocus = 2;
    public const int Explicit = 3;
}
