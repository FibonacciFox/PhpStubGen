<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.LocationKind
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the kind of location (source vs. metadata).
 */
class LocationKind
{
    public const int None = 0;
    public const int SourceFile = 1;
    public const int MetadataFile = 2;
    public const int XmlFile = 3;
    public const int ExternalFile = 4;
}
