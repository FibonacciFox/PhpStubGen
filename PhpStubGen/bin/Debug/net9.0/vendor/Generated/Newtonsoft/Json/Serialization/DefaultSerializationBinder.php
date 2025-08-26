<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.DefaultSerializationBinder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The default serialization binder used when resolving and loading classes from type names.
 */
class DefaultSerializationBinder extends \System\Runtime\Serialization\SerializationBinder implements \Newtonsoft\Json\Serialization\ISerializationBinder
{
    /**
     * When overridden in a derived class, controls the binding of a serialized object to a type.
     * @param string $assemblyName Specifies the  name of the serialized object.
     * @param string $typeName Specifies the  name of the serialized object.
     * @return \System\Type The type of the object the formatter creates a new instance of.
     */
    public function BindToType($assemblyName, $typeName) {}

}
