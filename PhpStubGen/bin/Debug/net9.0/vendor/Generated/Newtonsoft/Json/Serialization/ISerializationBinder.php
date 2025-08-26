<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.ISerializationBinder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows users to control class loading and mandate what class to load.
 */
interface ISerializationBinder
{
    /**
     * When implemented, controls the binding of a serialized object to a type.
     * @param string $assemblyName Specifies the  name of the serialized object.
     * @param string $typeName Specifies the  name of the serialized object
     * @return \System\Type The type of the object the formatter creates a new instance of.
     */
    public function BindToType($assemblyName, $typeName);

}
