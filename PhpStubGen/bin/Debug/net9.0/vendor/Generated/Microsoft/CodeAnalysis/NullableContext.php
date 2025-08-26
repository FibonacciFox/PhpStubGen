<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.NullableContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the state of the nullable analysis at a specific point in a file. Bits one and two correspond to whether the nullable feature is enabled. Bits three and four correspond to whether the context was inherited from the global context.
 */
class NullableContext
{
    public const int Disabled = 0;
    public const int WarningsEnabled = 1;
    public const int AnnotationsEnabled = 2;
    public const int Enabled = 3;
    public const int WarningsContextInherited = 4;
    public const int AnnotationsContextInherited = 8;
    public const int ContextInherited = 12;
}
