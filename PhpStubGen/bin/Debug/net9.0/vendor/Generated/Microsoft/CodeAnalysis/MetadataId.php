<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.MetadataId
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An Id that can be used to identify a metadata instance.  If two metadata instances have the same id then they are guaranteed to have the same content.  If two metadata instances have different ids, then the contents may or may not be the same.  As such, the id is useful as a key in a cache when a client wants to share data for a metadata reference as long as it has not changed.
 */
class MetadataId
{
}
