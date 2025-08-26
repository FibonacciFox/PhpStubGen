<?php
declare(strict_types=1);

namespace Roslyn\Utilities;

/**
 * Stub generated from .NET type Roslyn.Utilities.IObjectWritable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Objects that implement this interface know how to write their contents to an , so they can be reconstructed later by an .
 */
interface IObjectWritable
{
    /**
     * @property bool $ShouldReuseInSerialization Returns 'true' when the same instance could be used more than once. Instances that return 'false' should not be tracked for the purpose of de-duplication while serializing/deserializing.
     */
    /**
     * @param \Roslyn\Utilities\ObjectWriter $writer
     * @return void
     */
    public function WriteTo($writer);

}
