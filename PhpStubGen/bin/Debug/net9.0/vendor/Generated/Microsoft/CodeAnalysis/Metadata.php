<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Metadata
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents immutable assembly or module CLI metadata.
 */
abstract class Metadata implements \System\IDisposable
{
    /**
     * @var \Microsoft\CodeAnalysis\MetadataId
     * The id for this metadata instance.  If two metadata instances have the same id, then they have the same content.  If they have different ids they may or may not have the same content.
     */
    public $Id;

    /**
     * @var \Microsoft\CodeAnalysis\MetadataImageKind
     * Retrieves the  for this instance.
     */
    public $Kind;

    /**
     * Releases any resources associated with this instance.
     * @return void
     */
    public function Dispose() {}

    /**
     * Creates a copy of this object.
     * @return \Microsoft\CodeAnalysis\Metadata
     */
    public function Copy() {}

}
