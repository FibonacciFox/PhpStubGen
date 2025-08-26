<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.AutoCompleteFilterMode
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies how text in the text box portion of the control is used to filter items specified by the property for display in the drop-down.
 */
class AutoCompleteFilterMode
{
    public const int None = 0;
    public const int StartsWith = 1;
    public const int StartsWithCaseSensitive = 2;
    public const int StartsWithOrdinal = 3;
    public const int StartsWithOrdinalCaseSensitive = 4;
    public const int Contains = 5;
    public const int ContainsCaseSensitive = 6;
    public const int ContainsOrdinal = 7;
    public const int ContainsOrdinalCaseSensitive = 8;
    public const int Equals = 9;
    public const int EqualsCaseSensitive = 10;
    public const int EqualsOrdinal = 11;
    public const int EqualsOrdinalCaseSensitive = 12;
    public const int Custom = 13;
}
