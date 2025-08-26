<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.IContractResolver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Used by  to resolve a  for a given .
 */
interface IContractResolver
{
    /**
     * Resolves the contract for a given type.
     * @param \System\Type $type The type to resolve a contract for.
     * @return \Newtonsoft\Json\Serialization\JsonContract The contract for a given type.
     */
    public function ResolveContract($type);

}
