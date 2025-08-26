<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Accessibility
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Enumeration for common accessibility combinations.
 */
class Accessibility
{
    public const int NotApplicable = 0;
    public const int Private = 1;
    public const int ProtectedAndInternal = 2;
    public const int ProtectedAndFriend = 2;
    public const int Protected = 3;
    public const int Internal = 4;
    public const int Friend = 4;
    public const int ProtectedOrInternal = 5;
    public const int ProtectedOrFriend = 5;
    public const int Public = 6;
}
