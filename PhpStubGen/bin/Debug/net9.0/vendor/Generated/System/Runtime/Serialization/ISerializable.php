<?php
declare(strict_types=1);

namespace System\Runtime\Serialization;

/**
 * Stub generated from .NET type System.Runtime.Serialization.ISerializable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ISerializable
{
    /**
     * @param \System\Runtime\Serialization\SerializationInfo $info
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @return void
     */
    public function GetObjectData($info, $context);

}
