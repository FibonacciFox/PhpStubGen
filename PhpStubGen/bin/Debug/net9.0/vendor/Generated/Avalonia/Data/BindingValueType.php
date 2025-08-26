<?php
declare(strict_types=1);

namespace Avalonia\Data;

/**
 * Stub generated from .NET type Avalonia.Data.BindingValueType
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes the type of a .
 */
class BindingValueType
{
    public const int UnsetValue = 0;
    public const int DoNothing = 1;
    public const int TypeMask = 255;
    public const int HasValue = 256;
    public const int Value = 258;
    public const int HasError = 512;
    public const int BindingError = 515;
    public const int DataValidationError = 516;
    public const int BindingErrorWithFallback = 771;
    public const int DataValidationErrorWithFallback = 772;
}
