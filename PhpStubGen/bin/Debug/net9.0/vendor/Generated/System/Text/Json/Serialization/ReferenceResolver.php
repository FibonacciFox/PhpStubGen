<?php
declare(strict_types=1);

namespace System\Text\Json\Serialization;

/**
 * Stub generated from .NET type System.Text.Json.Serialization.ReferenceResolver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ReferenceResolver
{
    /**
     * @param string $referenceId
     * @param \System\Object $value
     * @return void
     */
    public function AddReference($referenceId, $value) {}

    /**
     * @param string $referenceId
     * @return \System\Object
     */
    public function ResolveReference($referenceId) {}

}
